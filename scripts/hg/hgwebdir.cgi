#!/usr/bin/env python3
#
# Mercurial repositories over HTTP (hgweb), see INSTALL. Apache runs this CGI
# from scripts/hg, where hgweb.config lists the repositories.

import os
os.environ["HGENCODING"] = "UTF-8"

from mercurial import demandimport; demandimport.enable()
from mercurial.hgweb import hgweb, wsgicgi

application = hgweb(b'hgweb.config')
wsgicgi.launch(application)
