--
-- projects_todo
--

CREATE TABLE IF NOT EXISTS `projects_todo` (
  `id` int(11) NOT NULL auto_increment,
  `projectid` int(11) NOT NULL,
  `version` varchar(15) collate utf8_bin NOT NULL,
  `status` enum('done','todo','working') COLLATE utf8_bin NOT NULL,
  `task` tinytext collate utf8_bin NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE = InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin AUTO_INCREMENT=1 ;

--
-- -----------------------------------------------
--

ALTER TABLE `projects_todo`
  ADD CONSTRAINT `constr_projects_projectid6` FOREIGN KEY (projectid) REFERENCES projects(id) ON DELETE CASCADE;