<?php
//   This file is a part of CodingTeam. Take a look at <http://codingteam.org>.
//   Copyright © 2007-2014 Erwan Briand <erwan@codingteam.net>
//
//   This program is free software: you can redistribute it and/or modify it
//   under the terms of the GNU Affero General Public License as published by
//   the Free Software Foundation, version 3 only.
//
//   This program is distributed in the hope that it will be useful, but
//   WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY
//   or FITNESS FOR A PARTICULAR PURPOSE. See the GNU Affero General Public
//   License for more details.
//
//   You should have received a copy of the GNU Affero General Public License
//   along with this program. If not, see <http://www.gnu.org/licenses/>.

/**
 * @file
 * This file include all global functions
 *
 * This file include all global functions needed by a lot of files of the
 * whole CodingTeam software.
 */


/**
 * Translate a string and add arguments
 *
 * Gets the translated string from gettext and add arguments in it with
 * the Python way instead of the *ugly* PHP way (sprintf).
 *
 * @param $str
 *   The string to be translated.
 * @param $args
 *   All arguments to be added.
 * @return
 *   The translated and formatted string.
 */
function i18n($str, $args=array())
{
    // If i18n is temporarily down
    global $shutdown_i18n;
    if ($shutdown_i18n)
        return $str;

    // Get the translated string
    $str = gettext($str);

    // Add arguments to the string if exist
    if (count($args) > 0)
        // Fetching all arguments
        foreach ($args as $key => $value)
        {
            // Decimal value
            if (is_numeric($value))
                $type = 'd';
            // String value
            elseif (is_string($value))
                $type = 's';
            // Anything else (NULL, boolean): print it as a string
            else
            {
                $type = 's';
                $value = (string)$value;
            }

            // Authorize errors
            if (!strstr($str, '%('.$key.')d') && $type == 'd')
                $type = 's';

            // Replace
            $str = str_replace('%('.$key.')'.$type, $value, $str);
        }

    // Return the translated string with arguments
    return $str;
}


/**
 * Is safe upload name
 *
 * Check the name of an uploaded file: no control characters, no path, no
 * hidden file (.htaccess) and no extension that a web server could run
 * (PHP…) or that a browser could open as a page on this site (HTML, SVG…).
 * The check covers every extension of the name: "a.php.txt" may also be
 * run by some Apache configurations.
 * @param $name
 *   The name of the file, as sent by the browser.
 * @return
 *   A boolean.
 */
function is_safe_upload_name($name)
{
    if (!is_string($name) || $name === '' ||
        preg_match('#[\x00-\x1F\x7F-\x9F/\\\\]#', $name) ||
        mb_substr($name, 0, 1) == '.')
        return FALSE;

    $forbidden = array('php', 'php3', 'php4', 'php5', 'php6', 'php7', 'php8',
                       'phtml', 'pht', 'phps', 'phar', 'shtml', 'html', 'htm',
                       'xhtml', 'xht', 'svg', 'svgz', 'xml', 'xsl',
                       'htaccess', 'htpasswd');

    $parts = explode('.', mb_strtolower($name));
    array_shift($parts);

    foreach ($parts as $extension)
        if (in_array(trim($extension), $forbidden))
            return FALSE;

    return TRUE;
}


/**
 * Is release file
 *
 * Check that the file of a download is a plain file name (a file uploaded
 * in the releases directory), not an URL or a path.
 * @param $file
 *   The file of the download.
 * @return
 *   A boolean.
 */
function is_release_file($file)
{
    return is_string($file) && $file !== '' && $file === basename($file) &&
           $file != '.' && $file != '..' && strpos($file, ':') === FALSE;
}


/**
 * CSRF token
 *
 * Get the anti-CSRF token of the current session (created if needed).
 * @return
 *   The token.
 */
function csrf_token()
{
    if (empty($_SESSION['csrf_token']))
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}


/**
 * Check CSRF token
 *
 * Every POST request must carry the token of the session, so that another
 * site cannot send a form on behalf of a member.
 * @return
 *   TRUE if the request is not a POST or if its token is right.
 */
function csrf_check()
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') != 'POST')
        return TRUE;

    $token = $_POST['ct_csrf_token'] ?? '';
    unset($_POST['ct_csrf_token']);

    return is_string($token) && !empty($_SESSION['csrf_token']) &&
           hash_equals($_SESSION['csrf_token'], $token);
}


/**
 * Add CSRF token to forms
 *
 * Add a hidden field with the anti-CSRF token in every POST form of a
 * page. It is done on the final output, after the cache, so each visitor
 * gets their own token.
 * @param $html
 *   The page.
 * @return
 *   The page with the tokens.
 */
function csrf_protect_forms($html)
{
    $field = '<input type="hidden" name="ct_csrf_token" value="'.
             csrf_token().'" />';

    return preg_replace_callback('#<form\b[^>]*>#i',
        function ($m) use ($field)
        {
            if (!preg_match('#\bmethod\s*=\s*["\']?post#i', $m[0]))
                return $m[0];

            return $m[0].'<div style="display: none;">'.$field.'</div>';
        }, $html);
}


/**
 * Generate a captcha
 *
 * Create a random question and an hash based on a previously generated
 * random key and the result of the question.
 *
 * @return
 *   An array with the user-side question and the hash.
 */
function generateCaptcha()
{
    $choice = rand(0, 1);
    if ($choice == 0)
    {
        // Character recognition captcha
        $n1 = rand(0, 3);
        $nt = array(0 => array(0 => i18n('first'),
                               1 => i18n('second'),
                               2 => i18n('third'),
                               3 => i18n('last')),
                    1 => array(0 => i18n('1th'),
                               1 => i18n('2nd'),
                               2 => i18n('3rd'),
                               3 => i18n('last')));

        // Tropical cyclone names in the South-West Indian Ocean from 2005/2006
        $words = array('Alvin', 'Boloetse', 'Carina', 'Diwa', 'Elia', 'Farda',
                 'Guduza', 'Helio', 'Isabella', 'Jaone', 'Kundai', 'Lindsay',
                 'Marinda', 'Nadety', 'Otile', 'Pindile', 'Quincy', 'Rugare',
                 'Sebina', 'Timba', 'Usta', 'Velo', 'Wilby', 'Xanda', 'Yuri',
                 'Zoelle', 'Anita', 'Bondo', 'Clovis', 'Dora', 'Enok', 'Favio',
                 'Gamede', 'Humba', 'Indlada', 'Jaya', 'Katse', 'Lisebo',
                 'Magoma', 'Newa', 'Olipa', 'Panda', 'Quincy', 'Rabeca',
                 'Shyra', 'Tsholo', 'Unokubi', 'Vuyane', 'Warura', 'Xylo',
                 'Yone', 'Zouleha', 'Ariel', 'Bongwe', 'Celina', 'Dama',
                 'Elnus', 'Fame', 'Gula', 'Hondo', 'Ivan', 'Jokwe', 'Kamba',
                 'Lola', 'Marabe', 'Nungu', 'Ofelia', 'Pulane', 'Qoli',
                 'Rossana', 'Sama', 'Tuma', 'Uzale', 'Vongai', 'Warona',
                 'Xina', 'Yamba', 'Zefa', 'Asma', 'Bernard', 'Cinda', 'Dongo',
                 'Eric', 'Fanele', 'Gael', 'Hina', 'Izilda', 'Jade', 'Kag',
                 'Lisebo', 'Magoma', 'Newa', 'Owami', 'Pulane', 'Qoli', 'Rute',
                 'Sama', 'Tsholo', 'Uzale', 'Vimbai', 'Wada', 'Xylo', 'Yamba',
                 'Zita', 'Anja', 'Bongani', 'Cleo', 'David', 'Edzani', 'Fami',
                 'Gelane', 'Hubert', 'Imani', 'Joel', 'Kanja', 'Lunda',
                 'Mohono', 'Nigel', 'Olympe', 'Pamela', 'Quentin', 'Rahim',
                 'Savana', 'Themba', 'Uyapo', 'Viviane', 'Walter', 'Xangy',
                 'Yemurai', 'Zanele'); // 974 La Réunion \o/

        // Random tropical cyclone pick
        $n0 = rand(0, count($words) - 1);

        // Random sentence pick
        $n2 = rand(0, 1);
        $ms = $nt[$n2][$n1];

        // Result
        if ($n1 == 0)
            $n = mb_substr($words[$n0], 0, 1);
        elseif ($n1 == 1)
            $n = mb_substr($words[$n0], 1, 1);
        elseif ($n1 == 2)
            $n = mb_substr($words[$n0], 2, 1);
        else
            $n = mb_substr($words[$n0], mb_strlen($words[$n0]) - 1, 1);

        // User-side answer
        $answer = i18n('Please write the %(what)s character of %(word)s.',
                       array('what' => $ms,
                             'word' => '<em>'.$words[$n0].'</em>'));

        // Hash (result and an already generated random key)
        $hash = sha1($n . $_SESSION['alea']);
    }
    elseif ($choice == 1)
    {
        // Numerical calculation captcha
        $n1 = rand(0, 10);
        $n2 = rand(0, 10);
        $nt = array(0  => i18n('zero'),
                    1  => i18n('one'),
                    2  => i18n('two'),
                    3  => i18n('three'),
                    4  => i18n('four'),
                    5  => i18n('five'),
                    6  => i18n('six'),
                    7  => i18n('seven'),
                    8  => i18n('eight'),
                    9  => i18n('nine'),
                    10 => i18n('ten'));

        // Operator: 0 for minus, 1 for plus, 2 for times
        $nc = rand(0, 2);

        // Random sentence pick
        $nd = rand(0, 2);

        // Number: 0 for integer, 1 for string
        $ne_1 = rand(0, 1);
        $ne_2 = rand(0, 1);

        // Generate user-side numbers
        $n1_s = (($ne_1 == 0) ? $n1 : $nt[$n1]);
        $n2_s = (($ne_2 == 0) ? $n2 : $nt[$n2]);

        // Sentences list
        $na = array(
            0 => array($n1_s.' - '.$n2_s,
                       $n1_s.' + '.$n2_s,
                       $n1_s.' * '.$n2_s),
            1 => array(
                i18n('%(1)s minus %(2)s', array(1 => $n1_s, 2 => $n2_s)),
                i18n('%(1)s plus %(2)s',  array(1 => $n1_s, 2 => $n2_s)),
                i18n('%(1)s times %(2)s', array(1 => $n1_s, 2 => $n2_s))),
            2 => array(
                i18n('%(1)s in which we will substract %(2)s',
                    array(1 => $n1_s, 2 => $n2_s)),
                i18n('%(1)s increased by the value of %(2)s',
                    array(1 => $n1_s, 2 => $n2_s)),
                i18n('%(1)s wisely multiplied by %(2)s',
                    array(1 => $n1_s, 2 => $n2_s))));

        // Result
        if ($nc == 0)
            $n = $n1 - $n2;
        elseif ($nc == 1)
            $n = $n1 + $n2;
        else
            $n = $n1 * $n2;

        // User-side answer
        $answer = $na[$nd][$nc];

        // Hash (result and an already generated random key)
        $hash = sha1($n . $_SESSION['alea']);
    }

    return array($answer, $hash);
}


/**
 * Generate an unique identifier
 *
 * Generate an identifier based on all ASCII characters or only on
 * alphanumeric characters.
 *
 * @param $ascii (optional)
 *   TRUE if you want to use all ASCII characters.
 * @return
 *   The identifier.
 */
function generateUniqueID($ascii=TRUE)
{
    if ($ascii)
        $hash_str = " !\"#$%&'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTU".
                    "VWXYZ[\\]^_`abcdefghijklmnopqrstuvwxyz{|}~";
    else
        $hash_str = 'abcdefghijkmnopqrstuvwxyz023456789';

    $hash_nb = 42;
    $hash = '';
    for($i=1; $i<=$hash_nb; $i++)
    {
        $nb = strlen($hash_str);
        // random_int() is a CSPRNG: these IDs are used as secret keys
        $nb = random_int(0, ($nb-1));
        $hash .= $hash_str[$nb];
    }

    return $hash;
}


/**
 * Transform tags in real URL
 *
 * Tags is the request array made by CodingTeam. This function use it
 * to generate the real URL
 *
 * @param $tag
 *   Often $this->page (in module's views).
 * @return
 *   An URL.
 */
function getURLbyTags($tag=FALSE)
{
    $ret = '';
    foreach ($tag as $key => $value)
        $ret .= $value.'/';

    return mb_substr($ret, 0, -1);
}


/**
 * Get user informations
 *
 * Get a class instance for an user. This function load the class
 * and return the class instance.
 *
 * @param $id
 *   Database identifier of the user.
 * @param $db
 *   The instance of the database class.
 * @param $loadby (optional)
 *   Database field to load from (empty if identifier).
 * @return
 *   An instance of User class.
 */
function getUser($id, $db, $loadby=FALSE)
{
    require_once(CT_BASEDIR.'/inc/modules/users/models/user.php');
    $user = new User($db);

    if (!$loadby)
        $ldu = $user->load($id, 'id');
    else
        $ldu = $user->load($id, $loadby);

    if ($ldu)
        return $user;
    else
        return FALSE;
}


/**
 * Get DVCS user
 *
 * Try to get a CodingTeam user with a commit author from a DVCS. This function
 * should be used with caution.
 *
 * @param $author
 *   The author.
 * @param $db
 *   The instance of the database class.
 * @return
 *   An instance of User class.
 */
function getDVCSUser($author, $db)
{
    $user = FALSE;

    if ($author == '-')
        return FALSE;

    // Try to get the user with an email
    $re = '([\\w\\-+]+(?:\\.[\\w\\-+]+)*@(?:[\\w\\-]+\\.)+[a\\-zA\\-Z]{2,7})';
    if ($c = preg_match_all("/".$re."/is", $author, $matches))
    {
        $email = $matches[1][0];
        $user = getUser($email, $db, 'email');
    }

    // Try to get the user with name and surname
    if (!$user)
    {
        $ns = explode(' ', $author);

        // Remove last element if it's a space
        if (empty(end($ns)))
            array_pop($ns);

        // Trying basic "Name Surname"
        if (count($ns) == 2)
        {
            $user = getUser($ns[1], $db, 'surname');
            if ($user && $user->getName() != $ns[0])
                $user = FALSE;
        }
        // Trying "Name1 Name2 Surname"
        elseif (count($ns) > 2)
        {
            $surname = array_pop($ns);
            $name = implode(' ', $ns);

            $user = getUser($surname, $db, 'surname');
            if ($user && $user->getName() != $name)
                $user = FALSE;
        }
    }

    // Try to get the user with a nickname
    if (!$user)
        $user = getUser($author, $db, 'nickname');

    return $user;
}


/**
 * Get DVCS username
 *
 * Get an username from a "John Doe <john.doe@domain.tld>" string. For use
 * only with non-existing accounts on the forge. It removes the mail from the
 * username.
 *
 * @param $author
 *   The author.
 * @return
 *   An username.
 */
function getDVCSUserName($author)
{
    $re = '([\\w\\-+]+(?:\\.[\\w\\-+]+)*@(?:[\\w\\-]+\\.)+[a\\-zA\\-Z]{2,7})';
    if ($c = preg_match_all("/".$re."/is", $author, $matches))
    {
        $email = $matches[1][0];

        if (strstr($author, ' <'.$email.'>'))
            $author = mb_substr($author, 0, -mb_strlen(' <'.$email.'>'));
    }

    return $author;
}


/**
 * Get a class
 *
 * Require a file, load the class and return the class instance.
 * If the class name contains `.`, the class is from a module. If not,
 * this is a global class.
 *
 * @param $class
 *   Name of the class.
 * @param $arg (optional)
 *   Argument for class loading.
 * @return
 *   An instance of the class.
 */
function getClass($class, $arg=FALSE)
{
    if (mb_strstr($class, '.'))
        $base = FALSE;
    else
        $base = TRUE;

    // This class is from the core of CodingTeam
    if ($base)
        $file = CT_BASEDIR.'/inc/classes/'.$class.'.php';

    // This class is a model of a module
    else
    {
        $grep = explode('.', $class);
        $module = $grep[0];
        $class = $grep[1];
        $file = CT_BASEDIR.'/inc/modules/'.$module.'/models/'.$class.'.php';
    }

    if (!file_exists($file))
        exit('Error.');
    else
    {
        require_once($file);
        $classname = ucfirst($class);
        if ($arg)
            // Create a new instance with args
            $object = new $classname($arg);
        else
            // Create a new instance
            $object = new $classname();

        return $object;
    }
}


/**
 * Get a static page
 *
 * Search if the page exists in the database and return it.
 *
 * @param $db
 *   The instance of the database class.
 * @param $page
 *   The name of the page.
 * @return
 *   An array with the title, the text, the date and the author of the page.
 */
function getStaticPage($db, $page)
{
    $texts = getClass('texts', $db);
    $txtval = $texts->get($page);

    if ($txtval)
    {
        $textview = getClass('textview');

        return array('title' => htmlspecialchars($txtval['title']),
                     'text' => $textview->prepare($txtval['text'],
                                                  $txtval['allow_nl2br']),
                     'date' => $txtval['date'],
                     'author' => $txtval['author']);
    }

    return FALSE;
}


/**
 * Internationalize date
 *
 * Change the format of the date in human readable.
 *
 * @param $date
 *   A date in the datetime format.
 * @param $lang
 *   A language code.
 * @param $relative
 *   A boolean, TRUE for relative date.
 * @return
 *   The new date.
 */
function i18nDate($date, $lang, $relative=FALSE)
{
    if ($relative)
    {
        $current = new DateTime(date('Y-m-d H:i:s'));
        $old = new DateTime($date);

        $interval = $current->diff($old);

        // "About 3 days ago" rather than "about 3 days and 0 hour ago"
        if ($interval->y > 0 && $interval->m == 0)
            $txt = i18n('About %(n)d %(unit)s ago.',
                        array('n' => $interval->y, 'unit' => ($interval->y > 1 ? i18n('years') : i18n('year'))));
        elseif ($interval->y == 0 && $interval->m > 0 && $interval->d == 0)
            $txt = i18n('About %(n)d %(unit)s ago.',
                        array('n' => $interval->m, 'unit' => ($interval->m > 1 ? i18n('months') : i18n('month'))));
        elseif ($interval->y == 0 && $interval->m == 0 && $interval->d > 0 && $interval->h == 0)
            $txt = i18n('About %(n)d %(unit)s ago.',
                        array('n' => $interval->d, 'unit' => ($interval->d > 1 ? i18n('days') : i18n('day'))));
        elseif ($interval->y > 0)
            $txt = i18n('About %(y)d %(yt)s and %(m)d %(mt)s ago.',
            array('y' => $interval->y, 'm' => $interval->m,
                  'yt' => ($interval->y > 1 ? i18n('years') : i18n('year')),
                  'mt' => ($interval->m > 1 ? i18n('months') : i18n('month'))
            ));
        elseif ($interval->m > 0)
            $txt = i18n('About %(m)d %(mt)s and %(d)d %(dt)s ago.',
            array('m' => $interval->m, 'd' => $interval->d,
                  'mt' => ($interval->m > 1 ? i18n('months') : i18n('month')),
                  'dt' => ($interval->d > 1 ? i18n('days') : i18n('day'))
            ));
        elseif ($interval->d > 0)
            $txt = i18n('About %(d)d %(dt)s and %(h)d %(ht)s ago.',
            array('d' => $interval->d, 'h' => $interval->h,
                  'dt' => ($interval->d > 1 ? i18n('days') : i18n('day')),
                  'ht' => ($interval->h > 1 ? i18n('hours') : i18n('hour'))
            ));
        elseif ($interval->h > 0)
        {
            if ($interval->h == 1 and $interval->i <= 15)
                $txt = i18n('About one hour ago.');
            elseif ($interval->h == 1 and $interval->i > 15)
                $txt = i18n('One hour ago.');
            elseif ($interval->h > 1)
                $txt = i18n('%(h)d hours ago.', array('h' => $interval->h));
        }
        elseif ($interval->i > 45)
            $txt = i18n('About one hour ago.');
        elseif ($interval->i > 10)
            $txt = i18n('%(m)d minutes ago.', array('m' => $interval->i));
        else
            $txt = i18n('A moment ago.');

        return $txt;
    }
    else
        if (mb_substr($lang, 0, 2) == 'fr')
        {
            $d = array();
            $d['day'] = mb_substr($date, 8, 2);
            $d['month'] = mb_substr($date, 5, 2);
            $d['year'] = mb_substr($date, 0, 4);
            $c = explode(' ', $date);

            $hours = ((isset($c[1])) ? $c[1] : '');

            return $d['day'].'/'.$d['month'].'/'.$d['year'].' '.$hours;
        }
        else
            return $date;
}


/**
 * Internationalize day
 *
 * Name a day for the headings of a timeline.
 *
 * @param $date
 *   A date (YYYY-MM-DD).
 * @param $lang
 *   A language code.
 * @return
 *   "Today", "Yesterday" or the date written in full (HTML-safe).
 */
function i18nDay($date, $lang)
{
    $day = DateTime::createFromFormat('!Y-m-d', mb_substr((string)$date, 0, 10));
    if (!$day)
        return htmlspecialchars((string)$date);

    $today = new DateTime('today');
    $diff = (int)$today->diff($day)->format('%r%a');

    if ($diff == 0)
        return i18n('Today');
    if ($diff == -1)
        return i18n('Yesterday');

    $months = array(1 => 'January', 'February', 'March', 'April', 'May',
                    'June', 'July', 'August', 'September', 'October',
                    'November', 'December');
    $month = i18n($months[(int)$day->format('n')]);

    if (mb_substr($lang, 0, 2) == 'fr')
        return (int)$day->format('j').' '.mb_strtolower($month).' '.$day->format('Y');

    return $month.' '.(int)$day->format('j').', '.$day->format('Y');
}


/**
 * Internationalize number
 *
 * Change the numbers in a human readable format.
 *
 * @param $number
 *   A raw number (int or float).
 * @param $lang
 *   A language code.
 * @return
 *   The new date.
 */
function i18nNumber($number, $lang)
{
    if (mb_substr($lang, 0, 2) == 'fr')
    {
        $decimal_separator = ',';
        $thousand_separator = ' ';
    }
    elseif (mb_substr($lang, 0, 2) == 'en')
    {
        $decimal_separator = '.';
        $thousand_separator = ',';
    }
    else
        return $number;

    // PHP writes decimals with a dot, whatever the language
    $virg = explode('.', (string)$number);
    if (isset($virg[1]))
        $decimal_number = mb_strlen($virg[1]);
    else
        $decimal_number = 0;

    return number_format($number, $decimal_number,
                                  $decimal_separator,
                                  $thousand_separator);
}


/**
 * Convert a date
 *
 * Convert a date from a format to another.
 *
 * @param $date
 *   The date.
 * @param $in
 *   The input format.
 * @param $out
 *   The output format.
 * @return
 *   The new date.
 */
function convertDate($date, $in, $out)
{
    // Input date is a datetime
    if ($in == 'datetime')
    {
        // Ouput date is RFC-822 compliant
        if ($out == 'rfc')
        {
            list($date, $hours) = explode(' ', $date);
            list($year, $month, $day) = explode('-', $date);
            list($hour, $min, $sec) = explode(':', $hours);
            return date('r', mktime($hour, $min, $sec, $month, $day, $year));
        }
        // Output date is a Unix timestamp
        elseif ($out == 'timestamp')
        {
            $_val = explode(' ', $date);
            $_date = explode('-', $_val[0]);
            $_time = explode(':', $_val[1]);

            if (!isset($_time[2]))
                $_time[2] = '00';

            return mktime($_time[0], $_time[1], $_time[2],
                          $_date[1], $_date[2], $_date[0]);
        }
    }
    // Input date is a timestamp
    elseif ($in == 'timestamp')
    {
        // Output date is RFC-3339 compliant
        if ($out == 'rfc.3339')
        {
            $date_ = date('Y-m-d\TH:i:s', $date);
            $matches = array();
            if (preg_match('/^([\-+])(\d{2})(\d{2})$/', date('O', $date),
                $matches))
                $date_ .= $matches[1].$matches[2].':'.$matches[3];
            else
                $date_ .= 'Z';
        }
        return $date_;
    }
    // Input date is format used by Subversion
    elseif ($in == 'svn')
    {
        // Output date is datetime
        if ($out == 'datetime')
        {
            return preg_replace(
                    "/(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2}):(\d{2}).(.*)Z/",
                    "$1-$2-$3 $4:$5:$6", $date);
        }
    }
    // Input date is format used by Mercurial
    elseif ($in == 'hg')
    {
        // Output date is datetime
        if ($out == 'datetime')
        {
            $_date = convertDate($date, 'datetime', 'timestamp');
            return date("Y-m-d H:i:s", $_date);
        }
    }
    // Input date is format used by Git
    elseif ($in == 'git')
    {
        // Output date is datetime
        if ($out == 'datetime')
        {
            return date("Y-m-d H:i:s", strtotime($date));
        }
    }
}


/**
 * Truncate a string
 *
 * Truncate a string with a certain number of allowed characters and
 * put a `…` after the string.
 *
 * @param $str
 *   The string.
 * @param $char
 *   The number of allowed characters.
 * @param $utf8
 *   TRUE for the '…' character.
 * @return
 *   The new string.
 */
function map_str($str, $char, $utf8=TRUE)
{
    if (mb_strlen($str) > $char)
        return mb_substr($str, 0, $char).(($utf8) ? '…' : '...');
    else
        return mb_substr($str, 0, $char);
}


/**
 * SVN decode
 *
 * Decode a string from SVN.
 *
 * @param $str
 *   The string.
 * @return
 *   The new string.
 */
function svn_decode($str)
{
    if (mb_detect_encoding($str) == 'ASCII')
    {
        $new = preg_replace_callback('/(\?\\\)(\\d+)/i', function ($m) {
            return chr(intval($m[2]));
        }, $str);
        $final = html_entity_decode($new, ENT_COMPAT, 'UTF-8');

        return htmlspecialchars($final);
    }
    else
        return htmlspecialchars($str);
}


/**
 * Send a mail
 *
 * Send a mail with pretty headers.
 *
 * @param $subject
 *   The subject of the mail.
 * @param $text
 *   The content of the mail.
 * @param $to
 *   The receiver of the mail.
 * @param $db
 *   The instance of the database class.
 * @return
 *   A boolean: TRUE if the mail is sended.
 */
function sendmail($subject, $text, $to, $db)
{
    $config = getClass('config', $db);
    $mailfrom = $config->get('global', 'mailfrom');

    $text_ = wordwrap($text, 70);
    $headers = 'From: '.$mailfrom."\r\n".
    'Reply-To: '.$mailfrom."\r\n".
    'X-Mailer: PHP/'.phpversion()."\r\n".
    'MIME-Version: 1.0'."\r\n".
    'Content-type: text/plain; charset=utf-8'."\r\n";

    // A server without a mail transport makes mail() warn: the callers
    // already tell the member when the mail could not be sent
    set_error_handler(function () { return TRUE; });
    $sent = mail($to, $subject, $text_, $headers);
    restore_error_handler();

    return (bool)$sent;
}


/**
 * Verifiy the level of the user
 *
 * Exit with a 401 HTTP code if the level of the user is not the wished one.
 *
 * @param $user_id
 *   The database id of the user.
 * @param $wished_level
 *   The level to be tested.
 * @param $session
 *   The instance of the session class.
 * @param $error
 *   The instance of the error class.
 * @param $db
 *   The instance of the database class.
 */
function verify_user_level($user_id, $wished_level, $session, $error, $db)
{
    if ($session->isLogged())
    {
        $user = getUser($user_id, $db);
        $level = $user->getLevel();

        if ($level != $wished_level)
            $error->displayError('401 Unauthorized.', 0, '401 Unauthorized');
    }
    else
        $error->displayError('401 Unauthorized.', 0, '401 Unauthorized');
}


/*
 * Check if can see project
 *
 * Exit if this user can't see this project.
 *
 * @param $valid
 *   Whatever the project is valid or not.
 * @param $private
 *   Whatever the project is private or not.
 * @param $pid
 *   The database identifier of the project.
 * @param $uid
 *   The database identifier of the user.
 * @param $session
 *   The instance of the Session class.
 * @param $db
 *   The instance of the Database class.
 * @param $e
 *   The instance of the Error class.
 * @param $features
 *   The list of enabled features.
 * @param $view
 *   The name of the current view.
 */
function check_can_see_project($valid, $private, $pid, $uid, $session, $db, $e,
                               $features, $view)
{
    // Validity
    if (!$valid)
        $e->displayError(i18n('This project have to be validated.'), 0);

    // Features
    $views = array('statistics', 'timeline', 'download', 'browse', 'bugs',
                   'roadmap', 'i18n', 'doc', 'news', 'forum');

    if (!empty($features) && in_array($view, $views))
    {
        $expfeat = explode('_', $features);

        if (!in_array($view, $expfeat))
            $e->displayError(i18n('This feature has been disabled by an '.
                                  'administrator.'), 0);
    }

    // Privacy
    if ($private)
    {
        $can_see_that_project = FALSE;

        if ($session->isLogged())
        {
            if ($_SESSION['id'] == $uid)
                $can_see_that_project = TRUE;
            else
            {
                $cl = getClass('project.admins', $db);
                $admins = $cl->getAdmins($pid, 'project');

                foreach ($admins as $admin)
                    if ($_SESSION['id'] == $admin['userid'])
                        $can_see_that_project = TRUE;
            }

            if (is_level($_SESSION['id'], 'administrator', $db))
                $can_see_that_project = TRUE;
        }

        if (!$can_see_that_project)
            $e->displayError(i18n('Project not found.'), 0, '404 Not Found');
    }
}


/**
 * Test the level
 *
 * Test if the level of the user is the wished one.
 *
 * @param $user_id
 *   The database id of the user.
 * @param $wished_level
*   The level to be tested.
 * @param $db
 *   The instance of the database class.
 * @return
 *   A boolean: TRUE if both user level and wished level are equal.
 */
function is_level($user_id, $wished_level, $db)
{
    if ($user_id)
    {
        $user = getUser($user_id, $db);
        $level = $user->getLevel();

        if ($level == $wished_level)
            return TRUE;
    }

    return FALSE;
}


/**
 * Test affiliation
 *
 * Test if the user is affiliated with the project as a project administrator.
 *
 * @param $user_id
 *   The database id of the user.
 * @param $project_id
 *   The database id of the project.
 * @param $db
 *   The instance of the database class.
 * @param $power (optional)
 *   A power.
 * @return
 *   A boolean: TRUE if user is a project administrator.
 */
function is_affiliation($user_id, $project_id, $db, $power=NULL)
{
    $project = getClass('projects.projects', $db);
    $iffound = $project->load($project_id);

    $result = FALSE;
    if ($iffound)
    {
        // Project initiator
        if ($user_id == $project->getUserid())
            $result = TRUE;
        else
        {
            // Project administrator
            $admins = getClass('project.admins', $db);
            $admins_list = $admins->getAdmins($project_id, 'project');

            $_p = $admins->getAvailablePowers();
            $powers = $_p[0];
            $bpowers = $_p[1];

            if (sizeof($admins_list) > 0)
                foreach ($admins_list as $admin)
                    if ($admin['userid'] == $user_id)
                    {
                        if (is_null($power))
                            $result = TRUE;
                        else
                        {
                            $powers = explode('_', $admin['powers']);

                            if (count($powers) > 0 && $powers[0] != '')
                            {
                                if (in_array($power, $powers))
                                    $result = TRUE;
                            }
                            else
                            {
                                if (in_array($power, $bpowers[$admin['role']]))
                                    $result = TRUE;
                            }
                        }
                    }
        }
    }
    return $result;
}


/**
 * Delete a cached page
 *
 * Delete the version of a page stored in the cache.
 *
 * @param $pagetag
 *   Often $this->page (in module's views).
 * @param $recursive (optional)
 *   TRUE if recursive deletion requested
 */
function deleteCacheVersion($pagetag, $recursive=FALSE)
{
    // Delete cached page for all available langs
    $langdir = opendir(CT_BASEDIR.'/i18n/');
    while ($lang = readdir($langdir))
        if ($lang != '..' && $lang != '.svn')
        {
            if ($lang == '.')
                $lang = 'en';

            // Delete cached page for all type (xhtml, rss and atom)
            foreach (array('xhtml', 'rss', 'atom') as $type)
            {
                $file = CT_BASEDIR.'/public/cache/'.$type.'/'.
                        $lang.str_replace('/', '-', $pagetag);
                if (is_file($file))
                    unlink($file);

                // For some browsers and users who loves / at the end of URLs
                if (is_file($file.'-'))
                    unlink($file.'-');

                if ($recursive)
                {
                    // Delete cached page that name starts with pagetag
                    $recdir = opendir(CT_BASEDIR.'/public/cache/'.$type);
                    while ($rec = readdir($recdir))
                        if (mb_substr($rec, 0, 1) != '.')
                        {
                            $strduo = $lang.str_replace('/', '-', $pagetag);
                            $sub = mb_substr($rec, 0, mb_strlen($strduo));
                            if ($sub == $strduo && $rec != $strduo)
                            {
                                unlink(CT_BASEDIR.'/public/cache/'.
                                       $type.'/'.$rec);
                            }
                        }
                }
            }
        }
}


/**
 * Clear the cache
 *
 * Clear all views stored in the cache (you can filter by category).
 *
 * @param $category
 *   The category of the cache to be cleared (XHTML, RSS or ATOM).
 */
function clear_cache($category)
{
    if (in_array($category, array('xhtml', 'rss', 'atom')))
    {
        $path = CT_BASEDIR.'/public/cache/'.$category.'/';
        $dir = opendir($path);

        while ($file = readdir($dir))
            if (mb_substr($file, 0, 1) != '.')
                unlink($path.$file);

        closedir($dir);
    }
}


/**
 * Reformat a size
 *
 * Improve the readability of a file size for humans
 *
 * @param $size
 *   The size to format
 */
function format_size($size)
{
    $sizes = array('B', 'kB', 'MB', 'GB');
    for ($i=0; $size > 1024 && $i < count($sizes) - 1; $i++)
        $size /= 1024;

    return round($size, 0).' '.$sizes[$i];
}


/**
 * Crypt a mail/jabber id (fight SPAM)
 *
 *
 * @param $mail
 *   The mail to crypt
 */
function cryptmail($mail)
{
    $cryptedmail = "";
    $len = strlen($mail);

    for ($x=0; $x<$len; $x++)
    {
        $ord = ord(substr($mail, $x, 1));
        $cryptedmail .= "&#$ord;";
    }
    return $cryptedmail;
}


/**
 * InversedVSort
 *
 * Inversed versions sorting.
 */
function invertedvsort($a, $b)
{
    if ($a['posid'] == $b['posid'])
        return 0;

    return ($a['posid'] > $b['posid']) ? -1 : 1;
}


/**
 * SpamFilter
 *
 * Filter a message and define if it would be a SPAM or not. This function
 * have to be used only for contents published by anonymous users.
 *
 * @param $userinput
 *   The input text.
 * @param $ct_db
 *   The instance of the database class.
 * @return
 *   TRUE if this message would be a SPAM.
 */
function spamfilter($userinput, $ct_db)
{
    $text = strtolower($userinput);
    $score = 0;

    // Anonymous users can post something?
    $config = getClass('config', $ct_db);
    $authorized = $config->get('global', 'authorize-anonymous-posts');
    if (!$authorized)
        $score += 5;

    // One 'http://' equals one point
    $score += substr_count($text, 'http://');

    // One 'www.' equals one half point
    $score += substr_count($text, 'www.') / 2;

    // One URL insertion equals one point
    $list = array('<a href=', '[url=', '[link=');
    foreach ($list as $word)
        $score += substr_count($text, $word);

    // One word in this list equals two points
    $list = array('viagra', 'cialis', 'meds', 'cheap', 'lottery', 'penis',
                  'enlarg', 'poker', 'insurance', 'ringtone', 'blackjack',
                  'casino', 'earn', 'weight', 'winner', 'free!', 'dollars',
                  '20%', '50%', '70%', '80%', '99%', 'cash', 'credit',
                  'satisfaction', 'fee', 'pharmacy', 'marketing', 'offer',
                  'promotion', 'bid', '$', '€', '£', 'porn', 'pr0n', 'video',
                  'russia', 'girl', 'customer', 'invoice', 'low prices',
                  'price', 'income', 'revenue', 'purchase', 'vegas', 'club',
                  'buy', 'tramadol', 'xanax', 'pill', 'holy', 'nude', '.com',
                  '. , ', 'site', 'nice', 'congrat', 'good', 'photo', 'pic',
                  'diet', 'drug', 'design');
    foreach ($list as $word)
        $score += substr_count($text, $word) * 2;

    // Content length must be superior to 5 characters
    if (mb_strlen($text) <= 5)
        $score += 5;

    if ($score >= 5)
        return TRUE;
}


/**
 * HTMLSourceView
 *
 * Show a beautiful syntax-highlighted source code in a semantic way and valid
 * XHTML 1.0 Strict and CSS 2.1.
 *
 * @param $source
 *   The source code you want to highlight.
 * @param $lang
 *   The language of this snippet.
 * @param $hlline (optional)
 *   A line you want to highlight.
 * @param $link (optional)
 *   An optional link base for lines anchors.
 * @param $n (optional)
 *   FALSE if you don't want to add line breaks.
 * @param $first (optional)
 *   The number of the first line (0 for the old links to the lines).
 * @return
 *   The HTMLSourceView.
 */
function HTMLSourceView($source, $lang, $hlline=FALSE, $link=FALSE, $n=TRUE,
                        $first=0)
{
    //if (file_exists('/usr/share/php-geshi/geshi.php'))
    //    require_once('/usr/share/php-geshi/geshi.php');
    //else
        require_once(CT_BASEDIR.'/inc/libs/geshi/geshi.php');

    $geshi = new GeSHi($source, $lang);
    $geshi->enable_line_numbers(GESHI_NO_LINE_NUMBERS);
    $geshi->set_header_type(GESHI_HEADER_NONE);
    $geshi->enable_multiline_span(FALSE);
    $geshi->enable_keyword_links(TRUE);
    $geshi->set_line_ending("\n");
    $_code = $geshi->parse_code();

    $code_ = explode("\n", $_code);

    if ($hlline)
    {
        list($hl_lines, $hl_line) = $hlline;
        array_pop($code_);
    }

    if ($link)
        list($url, $hash) = $link;

    $code_future = '';
    $code = '<div class="code border_top border_left border_bottom '.
            'border_right background_code_ln" style="width: 98%;">'.
            '<div class="border_right lines">';

    $i = 0;
    foreach ($code_ as $line)
    {
        if ($hlline && $hl_lines[$i] == $hl_line)
            $class = 'background_original';
        elseif ($i & 1)
            $class = 'background_code_first';
        else
            $class = 'background_code_second';

        if ($link)
        {
            $f = '<a href="'.$url.'#'.$hash.'line-'.($i + $first).'">';
            $l = '</a>';
        }

        $code .= '<span class="linenumber" '.((!$hlline) ? 'id="'.$hash.
                 'line-'.($i + $first).'"' : '').'>'.
                   (($hlline && $hl_lines[$i] == $hl_line) ? '<strong>' : '').
                   ((!$link) ? $hl_lines[$i] : $f.($i + $first).$l).
                   (($hlline && $hl_lines[$i] == $hl_line) ? '</strong>' : '').
                 '</span>'.(($n) ? "\n" : '');

        $code_future .= '<span class="line '.$class.'">'.$line.
                        (($n) ? "\n" : '').'</span>';

        $i ++;
    }

    $code .= '</div><div class="src"><pre>'.$code_future.'</pre></div></div>';
    return $code;
}


/**
 * Generate the pagination
 *
 * Generate the pagination in a fancy way.
 *
 * @param $total
 *   The total number of items.
 * @param $max
 *   The maximum number of items by page.
 * @param $page
 *   The page that is currently viewed.
 * @param $plink
 *   A prefix for the links.
 * @param $slink (optional)
 *   A suffix for the links.
 * @param $f (optional)
 *   TRUE to force pagenum even if it's 1.
 * @return
 *   The HTML-formed pagination.
 */
function generate_pagination($total, $max, $page, $plink, $slink='', $f=FALSE)
{
    $str = '';

    global $generate_pagination_infos_links;
    $generate_pagination_infos_links = array($plink, $slink, $f);

    // Construct link
    function crtlnk($i)
    {
        global $generate_pagination_infos_links;
        list($plink, $slink, $f) = $generate_pagination_infos_links;

        $lnk = $plink.(($i != 1 || $f) ? $i : '' ).$slink;
        return str_replace('//', '/', $lnk);
    }

    // Calculate
    if ($total > $max)
    {
        $str = '<div class="form">';

        $first_page = 1;
        $last_page = ceil($total/$max);

        $current_page = $page;
        if ($current_page == 0)
            $current_page = 1;

        // Javascript combobox
        $str .= '<form><select id="jscboxurl" name="sel" onChange="window.'.
        'location=document.getElementById(\'jscboxurl\').value" '.
        'style="padding:0;margin:0;">{links}</select></form>'.
        '</div><div class="links">';

        $content = '';
        for ($j=1; $j<=$last_page; $j++)
        {
            $content .= '<option value="'.crtlnk($j).'" '.
                        (($j == $current_page) ? 'selected="selected"' : '').
                        '>'.i18n('Page %(n)d on %(t)d',
                                 array('n' => $j, 't' => $last_page)).
                        '</option>';
        }

        $str = str_replace('{links}', $content, $str);

        // Links
        if ($current_page != $first_page)
            $str .= '<a href="'.crtlnk($first_page).'">'.
                    i18n('First (%(n)d)', array('n' => $first_page)).
                    '</a>';
        else
            $str .= '<a href="'.crtlnk($first_page).'" class="nolink">'.
                    i18n('First (%(n)d)',
                         array('n' => $first_page)).'</a>';

        if ($current_page - 4 > $first_page)
            $str .= '<a href="'.crtlnk($current_page - 1).'">'.
                    i18n('Previous (%(n)d)', array('n' => $current_page - 1)).
                    '</a><strong>…</strong>';

        for ($i=($current_page - 4); $i<($current_page + 5); $i++)
        {
            if ($i > 0 && $i <= $last_page)
            {
                if ($current_page == $i)
                    $str .= '<strong>'.$i.'</strong>';
                else
                    $str .= '<a href="'.crtlnk($i).'">'.$i.'</a>';

                $final_i = $i;
            }
        }

        if ($final_i < $last_page)
            $str .= '<strong>…</strong><a href="'.crtlnk($current_page + 1).'">'.
                    i18n('Next (%(n)d)', array('n' => $current_page + 1)).'</a>';

        if ($current_page != $last_page)
            $str .= '<a href="'.crtlnk($last_page).'">'.
                    i18n('Last (%(n)d)', array('n' => $last_page)).'</a>';
        else
            $str .= '<a href="'.crtlnk($last_page).'" class="nolink">'.
                    i18n('Last (%(n)d)',
                         array('n' => $last_page)).'</a>';

        $str .= '</div>';
    }
    else
    {
        $current_page = $page;
        $final_i = 0;
    }

    // Statistics
    if ($page == 0)
        $st_start = 0;
    else
        $st_start = ($current_page - 1) * $max;

    if ($final_i > $page)
        $st_total = $max * $current_page;
    else
        $st_total = $total;

    if ($page == 0)
        $st_write = 1;
    else
        $st_write = $st_start + 1;

    return array($str, array('total' => $st_total,
                             'write' => $st_write));
}


/**
 * Count new dashboard elements
 *
 * Ask if there are any new and unseen activity on projects for a given user.
 * Don't show activities caming from the user.
 *
 * @param $ct_db
 *   The instance of the database class.
 * @param $userid
 *   The user identifier.
 * @param $usernick
 *   The user nickname.
 * @param $lastseen
 *   The last element seen in the dashboard by this user.
 * @return
 *   The number of unseen elements.
 */
function count_new_dashboard_elements($ct_db, $userid, $usernick, $lastseen)
{
    if (!empty($lastseen))
    {
        $last_element = $lastseen;
        $last_datetime = explode('/', $last_element)[0];
        $last_hash = explode('/', $last_element)[1];

        $current_datetime = date('Y-m-d');
        $days = (int)floor((strtotime($current_datetime) -
                            strtotime($last_datetime))/86400);

        if ($days == 0)
            $days ++;

        // Get the timelines for the users' projects
        $classadm = getClass('project.admins', $ct_db);
        $classprj = getClass('projects.projects', $ct_db);
        $project_timeline = getClass('project.timeline', $ct_db);

        $f = array('download', 'bugs', 'bugs-updates', 'news', 'doc',
                   'code', 'forum', 'forum-answers', 'i18n');

        $prjids = array();
        foreach (array('projects', 'projects_admins') as $type)
        {
            $projects = $classadm->getAdmins($userid, 'user', $type);

            if (count($projects) > 0)
                foreach ($projects as $project)
                {
                    if (isset($project['projectid']))
                        $id = $project['projectid'];
                    else
                        $id = $project['id'];

                    $classprj->load($id);

                    if ($classprj->getValidity())
                        array_push($prjids, $classprj->getId());

                    $classprj->unload();
                }
        }
        $timeline = $project_timeline->getTimeline($prjids, $f,
                                                   $current_datetime,
                                                   $days);

        krsort($timeline);
        $item_number = 0;

        foreach ($timeline as $date)
        {
            $date_entries = $timeline[$date[0]];
            krsort($date_entries[1], SORT_NUMERIC);

            foreach ($date_entries[1] as $timestamp_entries)
            {
                foreach ($timestamp_entries as $item)
                {
                    // Test if this item is the last seen item
                    $element = $date[0].'/'.md5(implode(':', $item));

                    if ($element == $last_element)
                        break 3;

                    if ($item['author'] != $usernick)
                        $item_number ++;
                }
            }
        }

        $activities = $item_number;
    }
    else
        $activities = 0;

    return $activities;
}


/**
 * User avatar URL
 *
 * @param $user
 *   A User object.
 * @param $ct_db
 *   The database.
 * @return
 *   The address of the avatar of the user, escaped for HTML.
 */
function user_avatar_url($user, $ct_db)
{
    $baseavatar = 'public/images/icons/user-avatar_128.png';

    if (!$user)
        return $baseavatar;

    $avatar = $user->getAvatar();
    $nick = htmlspecialchars($user->getNickname());

    if ($avatar == '!jabber!')
    {
        $config = getClass('config', $ct_db);
        return $config->get('jabber', 'omnipresence-url').'avatar.php?hash='.
               md5(htmlspecialchars($user->getJid())).'&amp;default='.CT_BASEURL.$baseavatar;
    }
    if ($avatar == '!deleted!')
        return 'public/images/icons/user-deleted_128.png';
    if ($avatar != '!no!' && is_file(CT_BASEDIR.'/public/upload/avatars/'.$nick))
        return 'users/avatar/'.$nick;

    return $baseavatar;
}


/**
 * Show user infos
 *
 * Show the nickname, the avatar and other informations about an user.
 *
 * @param $user
 *   The user (nickname if not registered, database id if registered).
 * @param $ct_db
 *   The instance of the database class.
 * @param $lang
 *   The lang.
 * @param $view
 *   The kind of view you want (see above).
 * @return
 *   A piece of XHTML code that presents an user.
 */
function show_user_infos($user, $ct_db, $lang, $view='default')
{
    if (is_numeric($user))
    {
        $registered_id = $user;
        $user_registered = TRUE;
    }
    else
    {
        $unregistered_nick = $user;
        $user_registered = FALSE;
    }

    $return = '';
    $config = getClass('config', $ct_db);
    $baseavatar = 'public/images/icons/user-avatar_128.png';
    $deleavatar = 'public/images/icons/user-deleted_128.png';

    // This is an unregistered user
    if (!$user_registered)
    {
        $user_avatar = $baseavatar;
        $user_nick = htmlspecialchars($unregistered_nick);
        $user_name = i18n('Anonymous user');
    }
    // This is a registered user, get the data!
    else
    {
        $user = getUser($registered_id, $ct_db);

        $avatar = htmlspecialchars($user->getAvatar());
        $jabberid = htmlspecialchars($user->getJid());
        $website = htmlspecialchars($user->getUrl());
        $omnipresence_url = $config->get('jabber', 'omnipresence-url');

        $user_avatar = '';
        $user_nick = htmlspecialchars($user->getNickname());

        if ($user->getLevel() == 'deleted')
            $user_name = i18n('Deleted user');
        else
            $user_name = htmlspecialchars($user->getName()).' '.
                         htmlspecialchars($user->getSurname());

        $d = explode(' ', i18nDate($user->getDate(), $lang))[0];
        $user_date = i18n('Registered since %(d)s.',
                          array('d' => $d));

        $user_email = htmlspecialchars($user->getEmail());
        $user_level = $user->getLevel();

        $user_avatar = user_avatar_url($user, $ct_db);
    }

    // Now, we have all the data to show
    switch ($view)
    {
        case 'default':
            // Show: avatar, nickname, name
            // Can be used for unregistered users as well.
            $return = '<div class="user-avatar-default">
                         <img src="'.$user_avatar.'" alt="'.$user_nick.'"/>
                         <strong>'.$user_name.'</strong>
                         <br />'.
                      (($user_registered) ?
                        '<a href="users/show/'.$user_nick.'">' : '').
                      '@'.$user_nick.
                      (($user_registered) ?
                        '</a>' : '').'
                       </div>';
        break;

        case 'increase':
            // Show: avatar, nickname, name, email, JID, HTTP, API, message
            // Can NOT be used for unregistered users.
            $return = '<div class="usercard"><span class="text_minus">'.
                      $user_date.'</span><img src="'.$user_avatar.
                      '" alt="'.$user_nick.'" '.
                      'class="avatar" />';

            $return .= '<strong class="level">';
            if ($user_level == 'administrator')
                $return .= i18n('Administrator');
            elseif ($user_level == 'member')
                $return .= i18n('Member');
            elseif ($user_level == 'banned')
                $return .= i18n('Banned');
            $return .= '</strong>';

            $return .= '<a href="users/show/'.$user_nick.'"><strong>'.
                       $user_nick.'</strong></a><br />'.
                       '<span>'.$user_name.'</span>';

            $return .= '<ul class="actiontools">'.
                       '<li><a href="users/messages/new/'.$user_nick.
                       '" style="background-image: url(\''.
                       'public/images/icons/user-newmessage.png\');">'.
                       i18n('Send a private message').'</a></li>'.
                       '<li><a href="mailto:'.cryptmail($user_email).
                       '" style="background-image: url(\''.
                       'public/images/icons/email.png\');">'.
                       i18n('Send a mail to this user').'</a></li>';

            if (!empty($jabberid))
                $return .= '<li><a href="xmpp:'.cryptmail($jabberid).
                           '" style="background-image: url(\''.
                           'public/images/icons/xmpp.png\');">'.
                           i18n('Contact this user by XMPP').'</a></li>';

            if (!empty($website))
                $return .= '<li><a href="'.$website.
                           '" style="background-image: url(\''.
                           'public/images/icons/web-browser.png\');">'.
                           i18n('View the website of the user').'</a></li>';

            $return .= '</ul>';

            $return .= '</div>';
        break;

        case 'mini':
            // Show: avatar
            // Can NOT be used for unregistered users.
            $return = '<a href="users/show/'.$user_nick.'" title="'.$user_nick.
                      '"><img src="'.$user_avatar.'" alt="'.$user_nick.'" '.
                      'class="mini-avatar" />'.
                      '</a>';
        break;

        case 'nickname':
            // Show: nickname
            // Can be used for unregistered users as well.
            $return = $user_nick;
        break;

        case 'simple':
            // Show: avatar, nickname
            // Can be used for unregistered users as well.
            $return = '<div class="simple-avatar">'.
                      '<img src="'.$user_avatar.'" alt="'.$user_nick.'" />'.
                      (($user_registered) ?
                        '<a href="users/show/'.$user_nick.'">' : '').
                      '<strong>'.$user_nick.'</strong>'.
                      (($user_registered) ?
                        '</a>' : '').'</div>';
        break;

    }

    return $return;
}


/**
 * AI assistants of a commit
 *
 * Find the AI assistants that helped to write a commit, from the marks
 * their tools leave in its message: a trailer such as "Co-authored-by:"
 * or "Assisted-by:" naming an assistant, or a line such as "Generated
 * with Claude Code".
 *
 * @param $message
 *   A commit message, raw or escaped.
 * @return
 *   An array of key => name, empty when no assistant is found.
 */
function commitAIAssistants($message)
{
    // Key, name and pattern of the known assistants
    static $known = array(
        array('claude',   'Claude',         '/\b(claude|anthropic)\b/i'),
        array('codex',    'Codex',          '/\bcodex\b/i'),
        array('openai',   'ChatGPT',        '/\b(chat\s*gpt|openai|gpt-?[0-9o]+)\b/i'),
        array('deepseek', 'DeepSeek',       '/\bdeep\s*seek\b/i'),
        array('gemini',   'Gemini',         '/\b(gemini|jules)\b/i'),
        array('copilot',  'GitHub Copilot', '/\bcopilot\b/i'),
        array('cursor',   'Cursor',         '/\bcursor(\s+agent)?\b/i'),
        array('aider',    'Aider',          '/\baider\b/i'),
        array('mistral',  'Mistral',        '/\b(mistral|devstral|le\s+chat)\b/i'),
        array('qwen',     'Qwen',           '/\bqwen\b/i'),
        array('llama',    'Llama',          '/\b(code\s*)?llama\b/i'),
        array('grok',     'Grok',           '/\bgrok\b/i'),
        array('windsurf', 'Windsurf',       '/\b(windsurf|codeium)\b/i'),
        array('amazonq',  'Amazon Q',       '/\b(amazon\s+q|codewhisperer)\b/i'),
        array('junie',    'Junie',          '/\bjunie\b/i'),
        array('tabnine',  'Tabnine',        '/\btabnine\b/i'),
        array('devin',    'Devin',          '/\bdevin(-ai)?\b/i'));

    $text = preg_replace('#<br\s*/?>#i', "\n", (string)$message);
    $text = html_entity_decode(strip_tags($text), ENT_QUOTES, 'UTF-8');
    $found = array();

    $name = function ($value) use ($known) {
        foreach ($known as $assistant)
            if (preg_match($assistant[2], $value))
                return array($assistant[0], $assistant[1]);
        return FALSE;
    };

    foreach (preg_split('/\R/u', $text) as $line)
    {
        $line = trim($line);

        // A trailer: "Co-authored-by: Claude <noreply@anthropic.com>"
        if (preg_match('/^(co-authored-by|assisted-by|generated-by|ai-assisted-by|'.
                       'ai-agent|ai-model|ai-tool|coding-agent|made-with)\s*:\s*(.+)$/i', $line, $m))
        {
            $assistant = $name($m[2]);
            if ($assistant)
                $found[$assistant[0]] = $assistant[1];
            // An explicit AI trailer with an unknown name
            elseif (strtolower($m[1]) != 'co-authored-by')
                $found['ai'] = i18n('AI assistant');
        }
        // A signature: "Generated with Claude Code", "aider: ..."
        elseif (preg_match('/^(\W+\s*)?(generated|written|created|made)\s+(with|by|using)\s+(.+)$/iu', $line, $m) ||
                preg_match('/^(aider)\s*:/i', $line, $m))
        {
            $assistant = $name(end($m));
            if ($assistant)
                $found[$assistant[0]] = $assistant[1];
        }
    }

    return $found;
}


/**
 * AI badge of a commit
 *
 * @param $message
 *   A commit message, raw or escaped.
 * @param $compact
 *   TRUE to show the icon only, the names being in its tooltip.
 * @return
 *   The HTML of a badge, or an empty string.
 */
function commitAIBadge($message, $compact=FALSE)
{
    $assistants = commitAIAssistants($message);
    if (count($assistants) == 0)
        return '';

    $names = htmlspecialchars(implode(', ', $assistants));
    $title = i18n('Written with the help of %(ai)s', array('ai' => $names));
    $key = (count($assistants) == 1) ? key($assistants) : 'many';

    return '<span class="ai-badge ai-'.$key.(($compact) ? ' ai-badge-compact' : '').
           '" title="'.$title.'"><i class="fas fa-robot" aria-hidden="true"></i>'.
           '<span'.(($compact) ? ' class="ai-badge-name"' : '').'>'.(($compact) ? $title : $names).'</span></span>';
}


/**
 * Project contributors
 *
 * The committers of a project, the same person (with or without e-mail)
 * under one name, the most active first, each with the activity of the
 * last 12 months and, when they can be found, their account on the forge.
 *
 * @param $projectid
 *   A project's unique identifier.
 * @param $ct_db
 *   The database.
 * @param $lang
 *   A language code.
 * @param $limit
 *   The number of contributors to describe.
 * @return
 *   An array: total, people (count), others, active (last 90 days),
 *   newcomers (first commit in the last 12 months), busfactor (the fewest
 *   people who wrote half of the commits) and list (the contributors).
 */
function project_contributors($projectid, $ct_db, $lang, $limit=8)
{
    $months = array();
    for ($i = 11; $i >= 0; $i--)
        $months[] = date('Y-m', strtotime('first day of -'.$i.' month'));

    $people = array();
    $total = 0;
    foreach ((array)$ct_db->select('projects_commits', array('projectid' => $projectid), 'author, datetime') as $row)
    {
        $author = (string)$row['author'];
        $name = trim(preg_replace('/\s*<[^>]*>\s*$/', '', $author));
        if ($name === '')
            $name = $author;
        if (!isset($people[$name]))
            $people[$name] = array('nb' => 0, 'first' => $row['datetime'], 'last' => $row['datetime'],
                                   'email' => '', 'active' => array(), 'months' => array_fill_keys($months, 0));
        $p = &$people[$name];
        $p['nb'] ++;
        $p['first'] = min($p['first'], $row['datetime']);
        $p['last'] = max($p['last'], $row['datetime']);
        $month = substr($row['datetime'], 0, 7);
        $p['active'][$month] = TRUE;
        if (isset($p['months'][$month]))
            $p['months'][$month] ++;
        if ($p['email'] === '' && preg_match('/<([^>]+@[^>]+)>\s*$/', $author, $m))
            $p['email'] = $m[1];
        unset($p);
        $total ++;
    }
    uasort($people, function ($a, $b) { return $b['nb'] <=> $a['nb']; });

    $out = array('total' => $total, 'people' => count($people), 'others' => max(0, count($people) - $limit),
                 'active' => 0, 'newcomers' => 0, 'busfactor' => 0, 'list' => array());
    $sum = 0;
    foreach ($people as $p)
    {
        if (strtotime($p['last']) > time() - 90 * 86400)
            $out['active'] ++;
        if (strtotime($p['first']) > time() - 365 * 86400)
            $out['newcomers'] ++;
        if ($sum * 2 < $total)
        {
            $sum += $p['nb'];
            $out['busfactor'] ++;
        }
    }

    // Their accounts on the forge: same e-mail, nickname or full name
    $shown = array_slice($people, 0, $limit, TRUE);
    $accounts = array();
    if ($shown)
    {
        $q = function ($v) use ($ct_db) { return $ct_db->dbclass->quote($v); };
        $emails = $names = array();
        foreach ($shown as $name => $p)
        {
            $names[] = $q(mb_strtolower($name));
            if ($p['email'] !== '')
                $emails[] = $q(mb_strtolower($p['email']));
        }
        $where = 'LOWER(nickname) IN ('.implode(', ', $names).') OR LOWER(CONCAT(name, \' \', surname)) IN ('.implode(', ', $names).')'.
                 (($emails) ? ' OR LOWER(email) IN ('.implode(', ', $emails).')' : '');
        foreach ((array)$ct_db->select('', '', 'id, nickname, name, surname, email FROM users WHERE '.$where) as $u)
        {
            $accounts['e:'.mb_strtolower($u['email'])] = $u;
            $accounts['n:'.mb_strtolower($u['nickname'])] = $u;
            $accounts['n:'.mb_strtolower($u['name'].' '.$u['surname'])] = $u;
        }
    }

    // "12 days ago" rather than "about 12 days and 3 hours ago."
    $ago = function ($date) use ($lang) {
        $days = (int)floor((strtotime(date('Y-m-d')) - strtotime(substr($date, 0, 10))) / 86400);
        if ($days <= 0)
            return i18n('Today');
        if ($days == 1)
            return i18n('Yesterday');
        if ($days < 60)
            return i18n('%(nb)d days ago', array('nb' => $days));
        if ($days < 730)
            return i18n('%(nb)d months ago', array('nb' => round($days / 30.4)));
        return i18n('%(nb)d years ago', array('nb' => floor($days / 365.25)));
    };

    $top = $people ? reset($people)['nb'] : 0;
    $peak = 0;
    foreach ($shown as $p)
        $peak = max($peak, max($p['months']));
    foreach ($shown as $name => $p)
    {
        $spark = array();
        foreach ($p['months'] as $month => $nb)
            $spark[] = array('h' => ($peak > 0 && $nb > 0) ? max(12, round($nb / $peak * 100)) : 0,
                             'title' => i18nNumber($nb, $lang).' · '.$month);

        $u = $accounts['e:'.mb_strtolower($p['email'])] ?? $accounts['n:'.mb_strtolower($name)] ?? NULL;
        $user = ($u) ? getClass('users.user', $ct_db) : NULL;
        if ($user && !$user->load($u['id'], 'id'))
            $user = NULL;

        $out['list'][] = array(
            'name'     => htmlspecialchars($name),
            'initial'  => htmlspecialchars(mb_strtoupper(mb_substr($name, 0, 1))),
            'nick'     => ($u) ? htmlspecialchars($u['nickname']) : '',
            'avatar'   => ($user && strpos($avatar = user_avatar_url($user, $ct_db), 'user-avatar_128.png') === FALSE) ? $avatar : '',
            'nb'       => i18nNumber($p['nb'], $lang),
            'percent'  => i18nNumber(round($p['nb'] / max(1, $total) * 100, 1), $lang),
            'width'    => ($top > 0) ? round($p['nb'] / $top * 100, 1) : 0,
            'first'    => (function ($m) use ($lang) { return (mb_substr($lang, 0, 2) == 'fr') ? mb_strtolower($m) : $m; })(i18n(date('F', strtotime($p['first'])))).
                          ' '.date('Y', strtotime($p['first'])),
            'last'     => $ago($p['last']),
            'lastdate' => i18nDate($p['last'], $lang),
            'months'   => count($p['active']),
            'recent'   => strtotime($p['last']) > time() - 90 * 86400,
            'spark'    => $spark);
    }

    return $out;
}
?>
