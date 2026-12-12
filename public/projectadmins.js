function change_role_powers()
{
    change_role_powers_presets();

    // A group with no level checked falls back on "no"
    ['bug', 'news', 'forum'].forEach(function (group) {
        var full = document.getElementById('adm_chk_' + group + '_f');
        var basic = document.getElementById('adm_chk_' + group + '_b');
        var none = document.getElementById('adm_chk_' + group + '_n');
        if (none && !full.checked && !basic.checked)
            none.checked = true;
    });
}

function change_role_powers_presets()
{
    combo = document.getElementById('rolesetter')
    role = combo.options[combo.selectedIndex].value

    if (role == 'projectleader')
    {
        document.getElementById('adm_chk_project').checked = true;
        document.getElementById('adm_chk_commit').checked = true;
        document.getElementById('adm_chk_version').checked = true;
        document.getElementById('adm_chk_download').checked = true;
        document.getElementById('adm_chk_bug_f').checked = true;
        document.getElementById('adm_chk_bug_b').checked = false;
        document.getElementById('adm_chk_translate').checked = true;
        document.getElementById('adm_chk_translatereset').checked = true;
        document.getElementById('adm_chk_news_f').checked = true;
        document.getElementById('adm_chk_news_b').checked = false;
        document.getElementById('adm_chk_forum_f').checked = true;
        document.getElementById('adm_chk_forum_b').checked = false;
        document.getElementById('adm_chk_screenshot').checked = true;
        document.getElementById('adm_chk_accessright').checked = true;
        document.getElementById('adm_chk_feature').checked = true;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'graphicdesigner')
    {
        document.getElementById('adm_chk_project').checked = false;
        document.getElementById('adm_chk_commit').checked = false;
        document.getElementById('adm_chk_version').checked = false;
        document.getElementById('adm_chk_download').checked = false;
        document.getElementById('adm_chk_bug_f').checked = false;
        document.getElementById('adm_chk_bug_b').checked = false;
        document.getElementById('adm_chk_translate').checked = false;
        document.getElementById('adm_chk_translatereset').checked = false;
        document.getElementById('adm_chk_news_f').checked = false;
        document.getElementById('adm_chk_news_b').checked = false;
        document.getElementById('adm_chk_forum_f').checked = false;
        document.getElementById('adm_chk_forum_b').checked = false;
        document.getElementById('adm_chk_screenshot').checked = true;    
        document.getElementById('adm_chk_accessright').checked = false;
        document.getElementById('adm_chk_feature').checked = false;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'developer')
    {
        document.getElementById('adm_chk_project').checked = false;
        document.getElementById('adm_chk_commit').checked = true;
        document.getElementById('adm_chk_version').checked = true;
        document.getElementById('adm_chk_download').checked = true;
        document.getElementById('adm_chk_bug_f').checked = false;
        document.getElementById('adm_chk_bug_b').checked = true;
        document.getElementById('adm_chk_translate').checked = false;
        document.getElementById('adm_chk_translatereset').checked = false;
        document.getElementById('adm_chk_news_f').checked = false;
        document.getElementById('adm_chk_news_b').checked = false;
        document.getElementById('adm_chk_forum_f').checked = false;
        document.getElementById('adm_chk_forum_b').checked = false;
        document.getElementById('adm_chk_screenshot').checked = true;  
        document.getElementById('adm_chk_accessright').checked = false;
        document.getElementById('adm_chk_feature').checked = false;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'translater')
    {
        document.getElementById('adm_chk_project').checked = false;
        document.getElementById('adm_chk_commit').checked = false;
        document.getElementById('adm_chk_version').checked = false;
        document.getElementById('adm_chk_download').checked = false;
        document.getElementById('adm_chk_bug_f').checked = false;
        document.getElementById('adm_chk_bug_b').checked = false;
        document.getElementById('adm_chk_translate').checked = true;
        document.getElementById('adm_chk_translatereset').checked = false;
        document.getElementById('adm_chk_news_f').checked = false;
        document.getElementById('adm_chk_news_b').checked = false;
        document.getElementById('adm_chk_forum_f').checked = false;
        document.getElementById('adm_chk_forum_b').checked = false;
        document.getElementById('adm_chk_screenshot').checked = false;    
        document.getElementById('adm_chk_accessright').checked = false;
        document.getElementById('adm_chk_feature').checked = false;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'packager')
    {
        document.getElementById('adm_chk_project').checked = false;
        document.getElementById('adm_chk_commit').checked = false;
        document.getElementById('adm_chk_version').checked = false;
        document.getElementById('adm_chk_download').checked = true;
        document.getElementById('adm_chk_bug_f').checked = false;
        document.getElementById('adm_chk_bug_b').checked = false;
        document.getElementById('adm_chk_translate').checked = false;
        document.getElementById('adm_chk_translatereset').checked = false;
        document.getElementById('adm_chk_news_f').checked = false;
        document.getElementById('adm_chk_news_b').checked = false;
        document.getElementById('adm_chk_forum_f').checked = false;
        document.getElementById('adm_chk_forum_b').checked = false;
        document.getElementById('adm_chk_screenshot').checked = false;    
        document.getElementById('adm_chk_accessright').checked = false;
        document.getElementById('adm_chk_feature').checked = false;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'contributer')
    {
        document.getElementById('adm_chk_project').checked = false;
        document.getElementById('adm_chk_commit').checked = true;
        document.getElementById('adm_chk_version').checked = false;
        document.getElementById('adm_chk_download').checked = false;
        document.getElementById('adm_chk_bug_f').checked = false;
        document.getElementById('adm_chk_bug_b').checked = true;
        document.getElementById('adm_chk_translate').checked = false;
        document.getElementById('adm_chk_translatereset').checked = false;
        document.getElementById('adm_chk_news_f').checked = false;
        document.getElementById('adm_chk_news_b').checked = true;
        document.getElementById('adm_chk_forum_f').checked = false;
        document.getElementById('adm_chk_forum_b').checked = true;
        document.getElementById('adm_chk_screenshot').checked = true;    
        document.getElementById('adm_chk_accessright').checked = false;
        document.getElementById('adm_chk_feature').checked = false;
        document.getElementById('adm_chk_briefcase').checked = true;
    }
    else if (role == 'cur')
    {
        if(typeof(powers) != 'undefined')
        {
            document.getElementById('adm_chk_project').checked = powers['project'];
            document.getElementById('adm_chk_commit').checked = powers['commit'];
            document.getElementById('adm_chk_version').checked = powers['version'];
            document.getElementById('adm_chk_download').checked = powers['download'];
            document.getElementById('adm_chk_bug_f').checked = powers['bug-full'];
            document.getElementById('adm_chk_bug_b').checked = powers['bug-basic'];
            document.getElementById('adm_chk_translate').checked = powers['translate'];
            document.getElementById('adm_chk_translatereset').checked = powers['translate-reset'];
            document.getElementById('adm_chk_news_f').checked = powers['news-full'];
            document.getElementById('adm_chk_news_b').checked = powers['news-basic'];
            document.getElementById('adm_chk_forum_f').checked = powers['forum-full'];
            document.getElementById('adm_chk_forum_b').checked = powers['forum-basic'];
            document.getElementById('adm_chk_screenshot').checked = powers['screenshot'];    
            document.getElementById('adm_chk_accessright').checked = powers['accessright'];
            document.getElementById('adm_chk_feature').checked = powers['feature'];
            document.getElementById('adm_chk_briefcase').checked = powers['briefcase'];
        }
    }
}

// "No" is not a level: the power is withdrawn by not sending its field
document.addEventListener('submit', function (event) {
    event.target.querySelectorAll('input[type=radio][value=none]:checked').forEach(function (radio) {
        radio.disabled = true;
    });
});

// The form stays usable after going back in the history
window.addEventListener('pageshow', function () {
    document.querySelectorAll('input[type=radio][value=none]').forEach(function (radio) {
        radio.disabled = false;
    });
});
