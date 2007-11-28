-- # ***** BEGIN LICENSE BLOCK *****
-- #
-- #    This file is a part of CodingTeam. See <http://www.codingteam.net>.
-- #    Copyright (C) 2007 CodingTeam Team (See AUTHORS and THANKS for details)
-- #
-- #    This program is free software: you can redistribute it and/or modify
-- #    it under the terms of the GNU General Public License as published by
-- #    the Free Software Foundation, either version 3 of the License, or
-- #    (at your option) any later version.
-- #
-- #    This program is distributed in the hope that it will be useful,
-- #    but WITHOUT ANY WARRANTY; without even the implied warranty of
-- #    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- #    GNU General Public License for more details.
-- #
-- #    You should have received a copy of the GNU General Public License
-- #    along with this program.  If not, see <http://www.gnu.org/licenses/>.
-- #
-- # ***** END LICENSE BLOCK *****

--
-- notepad
--

CREATE TABLE `notepad` (
  `id` int(11) NOT NULL auto_increment,
  `pid` int(11) NOT NULL,
  `title` tinytext character set utf8 collate utf8_bin NOT NULL,
  `nickname` tinytext character set utf8 collate utf8_bin NOT NULL,
  `language` tinytext character set utf8 collate utf8_bin NOT NULL,
  `source` text character set utf8 collate utf8_bin NOT NULL,
  `code` text character set utf8 collate utf8_bin NOT NULL,
  `time` enum('d','m','f') character set utf8 collate utf8_bin NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;

-- 
-- user
-- 

CREATE TABLE `user` (
  `id` int(11) NOT NULL auto_increment,
  `nickname` varchar(30) NOT NULL,
  `password` varchar(40) NOT NULL,
  `surname` tinytext NOT NULL,
  `name` tinytext NOT NULL,
  `date` datetime NOT NULL,
  `email` tinytext NOT NULL,
  `jid` tinytext NOT NULL,
  `url` tinytext NOT NULL,
  `avatar` tinytext NOT NULL,
  `signature` text NOT NULL,
  `level` enum('administrator', 'moderator', 'member', 'banned') NOT NULL,
  `keyid` varchar(42) NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uninc0` (`nickname`),
  UNIQUE KEY `uninc1` (`keyid`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;