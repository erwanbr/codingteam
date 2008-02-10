-- # ***** BEGIN LICENSE BLOCK *****
-- #
-- #    This file is a part of CodingTeam. See <http://www.codingteam.net>.
-- #    Copyright (C) 2007-2008 CodingTeam (See AUTHORS and THANKS for details)
-- #
-- #    This program is free software: you can redistribute it and/or modify
-- #    it under the terms of the GNU Affero General Public License as
-- #    published by the Free Software Foundation, version 3 only.
-- #
-- #    This program is distributed in the hope that it will be useful,
-- #    but WITHOUT ANY WARRANTY; without even the implied warranty of
-- #    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- #    GNU Affero General Public License for more details.
-- #
-- #    You should have received a copy of the GNU Affero General Public License
-- #    along with this program.  If not, see <http://www.gnu.org/licenses/>.
-- #
-- # ***** END LICENSE BLOCK *****

--
-- notepad
--

CREATE TABLE IF NOT EXISTS `notepad` (
  `id` int(11) NOT NULL auto_increment,
  `pid` int(11) NOT NULL,
  `title` tinytext collate utf8_bin NOT NULL,
  `unregistered_nick` tinytext collate utf8_bin NOT NULL,
  `registered_id` int(11) NOT NULL,
  `author_ip` varchar(15) collate utf8_bin NOT NULL,
  `language` tinytext collate utf8_bin NOT NULL,
  `source` text collate utf8_bin NOT NULL,
  `time` enum('d','m','f') collate utf8_bin NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;

--
-- projects
--

CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL auto_increment,
  `name` tinytext collate utf8_bin NOT NULL,
  `dbname` varchar(30) collate utf8_bin NOT NULL,
  `website` tinytext collate utf8_bin NOT NULL,
  `logo` tinytext collate utf8_bin NOT NULL,
  `tags` varchar(50) collate utf8_bin NOT NULL,
  `platforms` tinytext collate utf8_bin NOT NULL,
  `languages` tinytext collate utf8_bin NOT NULL,
  `translations` tinytext collate utf8_bin NOT NULL,
  `category` tinytext collate utf8_bin NOT NULL,
  `license` tinytext collate utf8_bin NOT NULL,
  `text` text collate utf8_bin NOT NULL,
  `oneline` tinytext collate utf8_bin NOT NULL,
  `date` datetime NOT NULL,
  `userid` int(11) NOT NULL,
  `status` enum('planned','development','testing','alpha','beta','stable','abandonned') collate utf8_bin NOT NULL,
  `is_valid` tinyint(1) NOT NULL,
  `mail_paypal` tinytext collate utf8_bin NOT NULL,
  `cur_paypal` enum('USD','EUR') collate utf8_bin NOT NULL,
  `downloads` int(11) NOT NULL default '0',
  PRIMARY KEY  (`id`),
  UNIQUE KEY `dbname` (`dbname`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;

--
-- projects_admin
--

CREATE TABLE IF NOT EXISTS `projects_admins` (
  `projectid` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `role` enum('projectleader','graphicdesigner','developer','translater','packager','contributer') collate utf8_bin NOT NULL,
  UNIQUE KEY `admin` (`projectid`,`userid`,`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- texts
--

CREATE TABLE IF NOT EXISTS `texts` (
  `page` varchar(42) collate utf8_bin NOT NULL,
  `title` tinytext collate utf8_bin NOT NULL,
  `text` text collate utf8_bin NOT NULL,
  `date` datetime NOT NULL,
  `author` tinytext collate utf8_bin NOT NULL,
  UNIQUE KEY `page` (`page`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- 
-- users
-- 

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL auto_increment,
  `nickname` varchar(30) collate utf8_bin NOT NULL,
  `password` varchar(40) collate utf8_bin NOT NULL,
  `surname` tinytext collate utf8_bin NOT NULL,
  `name` tinytext collate utf8_bin NOT NULL,
  `date` datetime NOT NULL,
  `email` tinytext collate utf8_bin NOT NULL,
  `jid` tinytext collate utf8_bin NOT NULL,
  `url` tinytext collate utf8_bin NOT NULL,
  `avatar` tinytext collate utf8_bin NOT NULL,
  `signature` text collate utf8_bin NOT NULL,
  `level` enum('administrator','moderator','member','banned') collate utf8_bin NOT NULL,
  `keyid` varchar(42) collate utf8_bin NOT NULL,
  `lang` varchar(2) collate utf8_bin NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE KEY `uninc0` (`nickname`),
  UNIQUE KEY `uninc1` (`keyid`),
  UNIQUE KEY `uninc2` (`email`(255))
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;

--
-- -----------------------------------------------
--

ALTER TABLE `projects_admins`
  ADD CONSTRAINT `constr_projects_projectid` FOREIGN KEY(projectid) REFERENCES projects(id) ON DELETE CASCADE,
  ADD CONSTRAINT `constr_users_userid` FOREIGN KEY(userid) REFERENCES users(id) ON DELETE CASCADE; 