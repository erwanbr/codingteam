-- # ***** BEGIN LICENSE BLOCK *****
-- #
-- # This file is part of CodingTeam.
-- # CodingTeam is the legal property of Erwan Briand <xbright2005@gmail.com>
-- # Copyright (c) 2007 Erwan Briand
-- #
-- # This program is free software; you can redistribute it and/or modify
-- # it under the terms of the GNU General Public License version 2 as
-- # published by the Free Software Foundation
-- #
-- # This program is distributed in the hope that it will be useful,
-- # but WITHOUT ANY WARRANTY; without even the implied warranty of
-- # MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- # GNU General Public License for more details.
-- #
-- # You should have received a copy of the GNU General Public License
-- # along with this program; if not, write to the Free Software
-- # Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA  02111-1307  USA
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













-- --------------------------------------------------------
-- Idea
-- --------------------------------------------------------

--
-- project
--

CREATE TABLE `project` (
  `id` int(11) NOT NULL auto_increment,
  `creator_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `title` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `type` int(11) NOT NULL,
  `operating` varchar(30) NOT NULL,
  `logo` tinytext NOT NULL,
  `description` text NOT NULL,
  `state` enum('planning', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned') NOT NULL
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 PACK_KEYS=0;

-- --------------------------------------------------------





-- --------------------------------------------------------
-- Old
-- --------------------------------------------------------

-- 
-- Structure de la table `BHIST_ct2_upload`
-- 

CREATE TABLE `BHIST_ct2_upload` (
  `file` text NOT NULL,
  `pseudo` tinytext NOT NULL,
  `ip` tinytext NOT NULL,
  `date` datetime NOT NULL,
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `compteur_membre`
-- 

CREATE TABLE `compteur_membre` (
  `nick` varchar(30) NOT NULL,
  `time` int(11) NOT NULL default '0'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `compteur_visite`
-- 

CREATE TABLE `compteur_visite` (
  `compteur` double NOT NULL default '0',
  `date` date NOT NULL default '0000-00-00',
  `time` int(9) NOT NULL default '0',
  `duree` int(9) NOT NULL default '0',
  `ip` varchar(50) NOT NULL default '',
  PRIMARY KEY  (`ip`),
  KEY `compteur` (`compteur`,`date`),
  KEY `ip` (`ip`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_jabber_fortunes`
-- 

CREATE TABLE `ct2_jabber_fortunes` (
  `id` int(11) NOT NULL auto_increment,
  `date` datetime NOT NULL,
  `text` text NOT NULL,
  `jid` tinytext NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_member_mail_pref`
-- 

CREATE TABLE `ct2_member_mail_pref` (
  `member` int(11) NOT NULL,
  `display` int(1) NOT NULL default '0', -- affiche l'email
  `wiki_creator` int(1) NOT NULL default '0',
  `wiki_admin` int(1) NOT NULL default '0',
  `bugs_creator` int(1) NOT NULL default '0',
  `bugs_admin` int(1) NOT NULL default '0',
  `forum` int(1) NOT NULL default '0',
  `newsletter` int(1) NOT NULL default '0',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os`
-- 

CREATE TABLE `ct2_os` (
  `id` int(11) NOT NULL auto_increment,
  `creator_id` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `title` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `type` int(11) NOT NULL,
  `operating` varchar(30) NOT NULL,
  `logo` tinytext NOT NULL,
  `description` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- --------------------------------------------------------

-- ct2_projects_types, list of project types, may be replaced by a static file
CREATE TABLE `ct2_project_types` (
  `id` int(11) NOT NULL auto_increment,
  `type` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- ct2_project_licenses contains the list of all available licenses. Maybe we should use a fixed file, like for the transaltions and languages
CREATE TABLE `ct2_project_licenses` (
  `id` int(11) NOT NULL auto_increment,
  `license` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- ct2_project_translations contains the list of translations for a project
CREATE TABLE `ct2_project_translations` (
  `id_project` int(11) NOT NULL auto_increment,
  `translation` smallint NOT NULL,
  PRIMARY KEY (`id_project`, `translation`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- ct2_project_languages contains the list of languages used in a project
CREATE TABLE `ct2_project_languages` (
  `id_project` int(11) NOT NULL auto_increment,
  `language` smallint NOT NULL,
  PRIMARY KEY (`id_project`, `translation`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- 
-- Structure de la table `ct2_os_actu`
-- 

CREATE TABLE `ct2_os_actu` (
  `id` int(11) NOT NULL auto_increment,
  `title` tinytext NOT NULL,
  `id_author` int(11) NOT NULL,
  `text` text NOT NULL,
  `date` datetime NOT NULL,
  `project` int(11) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_bin`
-- 

CREATE TABLE `ct2_os_bin` (
  `id` int(11) NOT NULL auto_increment,
  `title` tinytext NOT NULL,
  `version` tinytext NOT NULL,
  `description` text NOT NULL,
  `file` text NOT NULL,
  `project` int(11) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_bug`
-- 

CREATE TABLE `ct2_os_bug` (
  `id` int(11) NOT NULL auto_increment,
  `project` int(11) NOT NULL default '0',
  `date` datetime NOT NULL,
  `author` tinytext NOT NULL,
  `title` tinytext NOT NULL,
  `message` text NOT NULL,
  `tag` text NOT NULL,
  `status` enum('open', 'closed') DEFAULT 'open',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_bug_reply`
-- 

CREATE TABLE `ct2_os_bug_reply` (
  `id` int(11) NOT NULL auto_increment,
  `id_reply` int(11) NOT NULL default '0',
  `date` datetime NOT NULL,
  `author` tinytext NOT NULL,
  `title` tinytext NOT NULL,
  `message` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_com`
-- 

CREATE TABLE `ct2_os_com` (
  `id` int(11) NOT NULL auto_increment,
  `project` int(11) NOT NULL default '0',
  `title` tinytext NOT NULL,
  `author` tinytext NOT NULL,
  `message` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_etat`
-- 

CREATE TABLE `ct2_os_etat` (
  `id_project` int(11) NOT NULL,
  `state` enum('planning', 'development', 'testing', 'alpha', 'beta', 'stable', 'abandonned') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_nb`
-- 

CREATE TABLE `ct2_os_nb` (
  `projet` int(11) NOT NULL default '0',
  `fichier` text NOT NULL,
  `nb` int(11) NOT NULL default '0'
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_screen`
-- 

CREATE TABLE `ct2_os_screen` (
  `id` int(11) NOT NULL auto_increment,
  `text` text NOT NULL,
  `img` text NOT NULL,
  `project` int(11) NOT NULL default '0',
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_svn`
-- 

CREATE TABLE `ct2_os_svn` (
  `id_project` int(11) NOT NULL,
  `texte` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_team`
-- 

CREATE TABLE `ct2_os_team` (
  `id` int(11) NOT NULL auto_increment,
  `id_project` int(11) text NOT NULL,
  `nick` tinytext NOT NULL,
  `rank` enum('leader', 'graphic', 'developper', 'translator', 'packager', 'contributor') NOT NULL,
  `admin` int(1) NOT NULL default '0',
  PRIMARY KEY  (`id`),
  UNIQUE (`id_project`, `nick`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_todo`
-- 

CREATE TABLE `ct2_os_todo` (
  `id` int(11) NOT NULL auto_increment,
  `id_project` int(11) NOT NULL default '0',
  `state` int(11) NOT NULL default '0',
  `description` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_todo_v`
-- 

CREATE TABLE `ct2_os_todo_v` (
  `id` int(11) NOT NULL default '0',
  `version` tinytext NOT NULL,
  `id_projet` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_trad`
-- 

CREATE TABLE `ct2_os_trad` (
  `id` int(11) NOT NULL auto_increment,
  `project` int(11) NOT NULL,
  `text` text NOT NULL,
  `lang` smallint NOT NULL,
  `author` tinytext NOT NULL,
  `id_text_project` int(11) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_trad_prop`
-- 

CREATE TABLE `ct2_os_trad_prop` (
  `id` int(11) NOT NULL auto_increment,
  `id_text` int(11) NOT NULL,
  `id_project` int(11) NOT NULL,
  `text` text NOT NULL,
  `author` tinytext NOT NULL,
  `lang` smallint NOT NULL,
  `cause` text NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_trad_state`
-- 

CREATE TABLE `ct2_os_trad_state` (
  `idprojet` int(11) NOT NULL,
  `state` enum('open', 'closed') NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_trad_tem`
-- 

CREATE TABLE `ct2_os_trad_tem` (
  `idprojet` int(11) NOT NULL,
  `template` text NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_wiki`
-- 

CREATE TABLE `ct2_os_wiki` (
  `id` int(11) NOT NULL auto_increment,
  `id_project` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `text` text NOT NULL,
  `page_name` tinytext NOT NULL,
  `author` tinytext NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `ct2_os_wiki_lock`
-- 

CREATE TABLE `ct2_os_wiki_lock` (
  `id_page` int(11) NOT NULL,
  `id_project` int(11) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `forum_commentaire`
-- 

CREATE TABLE `forum_comment` (
  `id` int(11) NOT NULL auto_increment,
  `topic` int(11) NOT NULL default '0',
  `author` tinytext NOT NULL,
  `message` text NOT NULL,
  `date` datetime NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- --------------------------------------------------------

-- 
-- Structure de la table `forum_sujet`
-- 

CREATE TABLE `forum_topic` (
  `id` int(11) NOT NULL auto_increment,
  `title` text NOT NULL,
  `author` text NOT NULL,
  `message` text NOT NULL,
  `cat` text NOT NULL,
  `type` text NOT NULL,
  `date` datetime NOT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- --------------------------------------------------------

-- 
-- Structure de la table `member`
-- 

CREATE TABLE `member` (
  `id` int(11) NOT NULL auto_increment,
  `nick` varchar(30) NOT NULL,
  `pass` varchar(32) NOT NULL,
  `surname` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `date_ins` datetime NOT NULL,
  `email` tinytext NOT NULL,
  `jid` tinytext NOT NULL,
  `url` tinytext NOT NULL,
  `avatar` tinytext NOT NULL,
  `signature` text NOT NULL,
  `description` text NOT NULL,
  `sex` enum('', 'man', 'woman') NOT NULL,
  `city` varchar(50) NOT NULL,
  `country` varchar(50) NOT NULL,
  `level` enum('admin', 'moderator', 'member', 'outcast') NOT NULL,
  PRIMARY KEY  (`id`),
  UNIQUE (`nick`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;

-- --------------------------------------------------------

-- 
-- Structure de la table `member_mess`
-- 

CREATE TABLE `member_mess` (
  `id` int(11) NOT NULL auto_increment,
  `id_recipient` int(11) NOT NULL,
  `id_author` int(11) NOT NULL,
  `date` datetime NOT NULL,
  `message` text NOT NULL,
  `topic` tinytext NOT NULL,
  `open` int(1) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- 
-- Structure de la table `pastebin`
-- 

CREATE TABLE `pastebin` (
  `pid` int(11) NOT NULL auto_increment,
  `poster` varchar(16) default NULL,
  `posted` datetime default NULL,
  `code` text,
  `parent_pid` int(11) default '0',
  `format` varchar(16) default NULL,
  `codefmt` mediumtext,
  `codecss` text,
  `domain` varchar(255) default '',
  `expires` datetime default NULL,
  `expiry_flag` enum('d','m','f') NOT NULL default 'm',
  PRIMARY KEY  (`pid`),
  KEY `domain` (`domain`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;
