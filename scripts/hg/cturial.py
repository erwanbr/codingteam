# -*- coding: utf-8 -*-

#   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
#   Copyright © 2011 Vincent Berset <msieurhappy@gmail.com>
#
#   This program is free software: you can redistribute it and/or modify it
#   under the terms of the GNU Affero General Public License as published by
#   the Free Software Foundation, version 3 only.
#
#   This program is distributed in the hope that it will be useful, but
#   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
#   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
#   License for more details.
#
#   You should have received a copy of the GNU Affero General Public License
#   along with this program. If not, see <http://www.gnu.org/licenses/>.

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


def get_real_fctx(fctx):
    return fctx.filectx(fctx.filerev())


def getinfo(ctx, path):
    path = '' if normpath(path) == '.' else normpath(path)
    dirname, basename = path_split(path)

    if path in ctx:
        fctx = get_real_fctx(ctx[path])
        return {
            'path'    : path,
            'name'    : basename,
            'revision': fctx.rev(),
            'author'  : fctx.user(),
            'message' : fctx.description(),
            'date'    : to_utc_datetime(fctx.date()),
            'size'    : fctx.size(),
            'type'    : 'file'
        }
    else:
        prefix = '' if path == '' else path + '/'
        ctx_rev = ctx.rev()
        rev = -1
        last_ctx = None
        for subfile in ctx:
            if subfile.startswith(prefix):
                fctx = get_real_fctx(ctx[subfile])
                file_rev = fctx.rev()
                if file_rev > rev:
                    rev = file_rev
                    last_ctx = fctx.changectx()
                    if rev == ctx_rev:
                        break

        if rev == -1:
            raise Abort('%s does not exist' % path)
        else:
            return {
                'path'    : path,
                'name'    : basename,
                'revision': last_ctx.rev(),
                'author'  : last_ctx.user(),
                'message' : last_ctx.description(),
                'date'    : to_utc_datetime(last_ctx.date()),
                'type'    : 'dir'
            }


def listdir(repo, ctx, path):
    def getfewinfo(path):
        info = getinfo(ctx, path)
        del info['message']
        del info['path']
        return info

    path = '' if normpath(path) == '.' else normpath(path)
    prefix = '' if path == '' else path + '/'
    segment = prefix.count('/')

    if path in ctx:
        raise Abort('%s is not a directory' % path)
    else:
        files = dict()
        rev = -1

        for path_ in ctx:
            dirname, filename = path_split(path_)
            if dirname == path:
                files[filename] = getfewinfo(path_)
                rev = max(rev, files[filename]['revision'])
            elif dirname.startswith(prefix):
                dir_ = dirname.split('/')[segment]
                if dir_ not in files:
                    files[dir_] = getfewinfo(prefix + dir_)
                    rev = max(rev, files[dir_]['revision'])

        if len(files) == 0:
            raise Abort('%s does not exist' % path)

        last_ctx = repo[rev]
        return {
            'revision'   : last_ctx.rev(),
            'author'     : last_ctx.user(),
            'message'    : last_ctx.description(),
            'date'       : to_utc_datetime(last_ctx.date()),
            'files'      : files,
        }


def diffsummary(repo, n, m, path):
    """ n must be lesser than m
    """
    path = '' if normpath(path) == '.' else normpath(path)

    def get_parents(ctx):
        if ctx.rev() > n:
            parents = set([ctx])
            for p in ctx.parents():
                parents.update(get_parents(p))
            return parents
        else:
            return set()

    files = set(f for p in get_parents(repo[m]) for f in p.files())
    if path in files:
        return [path]
    else:
        prefix = '' if path == '' else path + '/'
        issub = lambda x : x.startswith(prefix)
        return filter(issub, files)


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


def cmd_diffsummary(ui, repo, path='.', **opts):
    """ Retrieve list of modified files between speficied revisions.
        CodingTeam integration tool. JSON output.
    """
    try:
        rev = opts.get('rev', [''])[0].split(':')
        n = int(rev[0])
        m = int(rev[1])
        if not n < m:
            raise Abort('%d must be lesser than %d' % (n, m))
        files = diffsummary(repo, n, m, path)
        ui.write(JSONEncoder().encode(list(files)), '\n')
    except (IndexError, ValueError):
        raise Abort('Bad revision. Must be n:m where n < m.')


cmdtable = {
    'getinfo': (cmd_getinfo,
                [('r', 'rev', [], 'revision')], '[options] [PATH]'),
    'listdir': (cmd_listdir,
                [('r', 'rev', [], 'revision')], '[options] [DIRECTORY]'),
    'diffsummary': (cmd_diffsummary,
                    [('r', 'rev', [], 'revision')], '[options] [PATH]')
}
