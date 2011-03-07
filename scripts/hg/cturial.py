from json import JSONEncoder
from datetime import datetime
from mercurial.util import Abort
from os.path import normpath, split as path_split


class InfoEncoder(JSONEncoder):
    def default(self, obj):
        if isinstance(obj, datetime):
            return obj.isoformat(' ')
        else:
            return JSONEncoder.default(self, obj)


def to_utc_datetime(date):
    return datetime.utcfromtimestamp(date[0] + date[1])


def getinfo(ctx, path):
    path = '' if normpath(path) == '.' else normpath(path)
    dirname, basename = path_split(path)

    if path in ctx:
        fctx = ctx[path]
        # get from "real" ctx because fctx.filerev() is buggy
        fctx = fctx.filectx(fctx.filerev()).changectx()[path]
        return {
            'path'    : path,
            'filename': basename,
            'revision': fctx.rev(),
            'author'  : fctx.user(),
            'message' : fctx.description(),
            'date'    : to_utc_datetime(fctx.date()),
            'size'    : fctx.size(),
            'type'    : 'file'
        }
    else:
        prefix = '' if path == '' else path + '/'
        size = 0
        rev = -1
        last_ctx = None
        for subfile in ctx:
            if subfile.startswith(prefix):
                fctx = ctx[subfile]
                real_ctx = fctx.filectx(fctx.filerev()).changectx()
                # get from "real" ctx because fctx.filerev() is buggy
                fctx = real_ctx[subfile]
                size += fctx.size()
                file_rev = fctx.rev()
                if file_rev > rev:
                    rev = file_rev
                    last_ctx = real_ctx

        if rev == -1:
            raise Abort('%s does not exist' % path)
        else:
            return {
                'path'    : path,
                'filename': dirname[len(prefix):].split('/')[0],
                'revision': last_ctx.rev(),
                'author'  : last_ctx.user(),
                'message' : last_ctx.description(),
                'date'    : to_utc_datetime(last_ctx.date()),
                'size'    : size,
                'type'    : 'directory'
            }


def listdir(repo, ctx, path):
    def getfewinfo(path):
        info = getinfo(ctx, path)
        del info['type']
        del info['message']
        return info

    path = '' if normpath(path) == '.' else normpath(path)
    prefix = '' if path == '' else path + '/'
    prefix_len = len(prefix)

    if path in ctx:
        raise Abort('%s is not a directory' % path)
    else:
        files = dict()
        directories = dict()
        rev = -1
        size = 0

        for path_ in ctx:
            dirname, filename = path_split(path_)
            if dirname == path:
                files[filename] = getfewinfo(path_)
                rev = max(rev, files[filename]['revision'])
                size += files[filename]['size']
            elif dirname.startswith(prefix):
                dir_ = dirname[prefix_len:].split('/')[0]
                if dir_ not in directories:
                    directories[dir_] = getfewinfo(path_)
                    rev = max(rev, directories[dir_]['revision'])
                    size += directories[dir_]['size']

        if len(files) == 0 and len(directories) == 0:
            raise Abort('%s does not exist' % path)

        last_ctx = repo[rev]
        return {
            'path'       : path,
            'revision'   : last_ctx.rev(),
            'author'     : last_ctx.user(),
            'message'    : last_ctx.description(),
            'date'       : to_utc_datetime(last_ctx.date()),
            'size'       : size,
            'files'      : files,
            'directories': directories
        }


def opts_getrev(opts):
    rev = 'tip'
    maybe_rev = opts['rev']
    if maybe_rev and len(maybe_rev) == 1:
        rev = maybe_rev[0]
    return rev


def cmd_getinfo(ui, repo, path='.', **opts):
    """ Retrieve informations about a given path.
        CodingTeam integration tool. JSON output.
    """
    ctx = repo[opts_getrev(opts)]
    info = getinfo(ctx, path)
    ui.write(InfoEncoder().encode(info), '\n')


def cmd_listdir(ui, repo, path='.',  **opts):
    """ List directory contents.
        CodingTeam integration tool. JSON output.
    """
    ctx = repo[opts_getrev(opts)]
    info = listdir(repo, ctx, path)
    ui.write(InfoEncoder().encode(info), '\n')


cmdtable = {
    'getinfo': (cmd_getinfo,
                [('r', 'rev', [], 'revision')], '[options] [PATH]'),
    'listdir': (cmd_listdir,
                [('r', 'rev', [], 'revision')], '[options] [DIRECTORY]')
}
