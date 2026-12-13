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

# Mercurial extension used by the code browser (getinfo, listdir and
# diffsummary commands, JSON output). Written for Mercurial 5.x and later on
# Python 3, where Mercurial handles paths and options as bytes.

from json import JSONEncoder
from datetime import datetime
from os.path import normpath, split as path_split

from mercurial import error, registrar, scmutil

cmdtable = {}
command = registrar.command(cmdtable)
testedwith = b'7.2'


def to_str(value):
    return value.decode('utf-8', 'replace') if isinstance(value, bytes) else value


class InfoEncoder(JSONEncoder):
    def default(self, obj):
        if isinstance(obj, datetime):
            return obj.isoformat(' ')
        elif isinstance(obj, bytes):
            return to_str(obj)
        else:
            return JSONEncoder.default(self, obj)


def encode(obj):
    return InfoEncoder().encode(obj).encode('utf-8') + b'\n'


def to_local_datetime(date):
    # Server local time, like the Git and Subversion browsers. date is
    # (Unix time, offset of the committer), the offset is only for display.
    return datetime.fromtimestamp(date[0])


def clean_path(path):
    path = normpath(path)
    return b'' if path == b'.' else path


def get_real_fctx(fctx):
    return fctx.filectx(fctx.filerev())


def getinfo(ctx, path):
    path = clean_path(path)
    dirname, basename = path_split(path)

    if path in ctx:
        fctx = get_real_fctx(ctx[path])
        return {
            'path'    : path,
            'name'    : basename,
            'revision': fctx.rev(),
            'author'  : fctx.user(),
            'message' : fctx.description(),
            'date'    : to_local_datetime(fctx.date()),
            'size'    : fctx.size(),
            'type'    : 'file'
        }
    else:
        prefix = b'' if path == b'' else path + b'/'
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
            raise error.Abort(b'%s does not exist' % path)
        else:
            return {
                'path'    : path,
                'name'    : basename,
                'revision': last_ctx.rev(),
                'author'  : last_ctx.user(),
                'message' : last_ctx.description(),
                'date'    : to_local_datetime(last_ctx.date()),
                'type'    : 'dir'
            }


def listdir(repo, ctx, path):
    def getfewinfo(path):
        info = getinfo(ctx, path)
        del info['message']
        del info['path']
        return info

    path = clean_path(path)
    prefix = b'' if path == b'' else path + b'/'
    segment = prefix.count(b'/')

    if path in ctx:
        raise error.Abort(b'%s is not a directory' % path)
    else:
        files = dict()
        rev = -1

        for path_ in ctx:
            dirname, filename = path_split(path_)
            if dirname == path:
                files[to_str(filename)] = getfewinfo(path_)
                rev = max(rev, files[to_str(filename)]['revision'])
            elif dirname.startswith(prefix):
                dir_ = dirname.split(b'/')[segment]
                if to_str(dir_) not in files:
                    files[to_str(dir_)] = getfewinfo(prefix + dir_)
                    rev = max(rev, files[to_str(dir_)]['revision'])

        if len(files) == 0:
            raise error.Abort(b'%s does not exist' % path)

        last_ctx = repo[rev]
        return {
            'revision'   : last_ctx.rev(),
            'author'     : last_ctx.user(),
            'message'    : last_ctx.description(),
            'date'       : to_local_datetime(last_ctx.date()),
            'files'      : files,
        }


def diffsummary(repo, n, m, path):
    """ n must be lesser than m
    """
    path = clean_path(path)

    # Changesets between n (excluded) and m, walked without recursion so that
    # a long history does not hit Python's recursion limit
    seen = set()
    todo = [repo[m]]
    while todo:
        ctx = todo.pop()
        if ctx.rev() > n and ctx.rev() not in seen:
            seen.add(ctx.rev())
            todo.extend(ctx.parents())

    files = set(f for r in seen for f in repo[r].files())
    if path in files:
        return [path]
    else:
        prefix = b'' if path == b'' else path + b'/'
        return sorted(f for f in files if f.startswith(prefix))


def opts_getrev(repo, opts):
    rev = b'tip'
    maybe_rev = opts.get('rev')
    if maybe_rev and len(maybe_rev) == 1:
        rev = maybe_rev[0]
    return scmutil.revsingle(repo, rev)


@command(b'getinfo', [(b'r', b'rev', [], b'revision')], b'[options] [PATH]')
def cmd_getinfo(ui, repo, path=b'.', **opts):
    """ Retrieve informations about a given path.
        CodingTeam integration tool. JSON output.
    """
    info = getinfo(opts_getrev(repo, opts), path)
    ui.write(encode(info))


@command(b'listdir', [(b'r', b'rev', [], b'revision')], b'[options] [DIRECTORY]')
def cmd_listdir(ui, repo, path=b'.', **opts):
    """ List directory contents.
        CodingTeam integration tool. JSON output.
    """
    info = listdir(repo, opts_getrev(repo, opts), path)
    ui.write(encode(info))


@command(b'diffsummary', [(b'r', b'rev', [], b'revision')], b'[options] [PATH]')
def cmd_diffsummary(ui, repo, path=b'.', **opts):
    """ Retrieve list of modified files between speficied revisions.
        CodingTeam integration tool. JSON output.
    """
    try:
        rev = (opts.get('rev') or [b''])[0].split(b':')
        n = int(rev[0])
        m = int(rev[1])
    except (IndexError, ValueError):
        raise error.Abort(b'Bad revision. Must be n:m where n < m.')
    if not n < m:
        raise error.Abort(b'%d must be lesser than %d' % (n, m))
    ui.write(encode(diffsummary(repo, n, m, path)))
