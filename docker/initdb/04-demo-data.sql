-- Demo data for local testing only. Login: admin / admin
INSERT INTO `users` (`id`, `nickname`, `password`, `apache_password`, `surname`, `name`, `date`, `email`, `jid`, `url`, `avatar`, `level`, `keyid`, `lang`, `unread_messages`, `notifs`, `dashboard_lastelement`) VALUES
(1, 'admin', MD5('admin'), '', 'Admin', 'Forge', NOW(), 'admin@localhost', '', '', '', 'administrator', 'demo-admin-key', 'en', 0, 'no', ''),
(2, 'alice', MD5('alice'), '', 'Alice', 'Demo', NOW(), 'alice@localhost', '', '', '', 'member', 'demo-alice-key', 'fr', 0, 'no', '');

INSERT INTO `projects` (`id`, `name`, `dbname`, `website`, `logo`, `tags`, `platforms`, `languages`, `translations`, `category`, `license`, `text`, `allow_nl2br`, `oneline`, `date`, `userid`, `is_valid`, `is_private`, `mail_paypal`, `cur_paypal`, `downloads`, `popularity`, `scm`, `features`) VALUES
(1, 'Demo project', 'demo', 'http://localhost', '', 'demo,test', 'linux', 'php', '', 'database', 'gnuagpl', 'A demo project used by the Docker smoke test.', 1, 'A demo project', NOW(), 1, 1, 0, '', 'EUR', 0, 0, 'git', NULL);

INSERT INTO `projects_admins` (`projectid`, `userid`, `role`, `powers`) VALUES
(1, 1, 'projectleader', '');

INSERT INTO `projects_versions` (`projectid`, `version`, `status`, `posid`) VALUES
(1, '1.0', 'development', 1);

INSERT INTO `projects_bugs` (`projectid`, `name`, `text`, `allow_nl2br`, `unregistered_nick`, `registered_id`, `author_ip`, `version`, `milestone`, `priority`, `type`, `status`, `assignedid`, `tags`, `datetime`) VALUES
(1, 'First demo bug', 'Something is broken.', 1, '', 1, '127.0.0.1', '1.0', '1.0', 'normal', 'bugreport', 'confirmed', NULL, 'ui', NOW());

INSERT INTO `projects_news` (`projectid`, `link`, `title`, `text`, `allow_nl2br`, `authorid`, `datetime`) VALUES
(1, 'first-news', 'First news', 'Hello world.', 1, 1, NOW());

INSERT INTO `teams` (`id`, `name`, `dbname`, `rule`, `logo`, `text`, `allow_nl2br`, `date`, `leader_id`, `related_projects`, `mailinglist`, `xmppchatroom`) VALUES
(1, 'Demo team', 'demo-team', 'public', '', 'A demo team.', 1, NOW(), 1, '1', '', '');

INSERT INTO `teams_members` (`team_id`, `user_id`) VALUES (1, 1);

INSERT INTO `texts` (`page`, `title`, `text`, `allow_nl2br`, `date`, `author`) VALUES
('tou', 'Terms of use', 'Demo terms of use for local testing.', 1, NOW(), 'admin');
