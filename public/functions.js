function insert_in_textarea(txt)
{
    if (txt == 'bold')
        richtxt = '<span style="font-weight: bold;"></span>';
    else if (txt == 'italic')
        richtxt = '<span style="font-style: italic;"></span>';
    else if (txt == 'underline')
        richtxt = '<span style="font-decoration: none;"></span>';
    else if (txt == 'ul')
        richtxt = '<ul><li></li></ul>';
    else if (txt == 'link')
        richtxt = '<a href=""></a>';
    else if (txt == 'img')
        richtxt = '<img src="" alt="" />';
    else if (txt == 'quote')
        richtxt = '<p class="quote"></p>';
    else if (txt == 'sad')
        richtxt = " :'("
    else
        richtxt = txt;

    message = document.getElementById('form').text.value;
    richmessage = message + richtxt;
    document.getElementById('form').text.value = richmessage + '\n';
}

    document.write('<a onclick="insert_in_textarea(\'bold\');" title="Bold"> \
                    <img src="public/images/icons/actions/format-text-bold.png" class="javascriptbutton" alt="Bold" /></a>');
    document.write('<a onclick="insert_in_textarea(\'italic\');" title="Italic"> \
                    <img src="public/images/icons/actions/format-text-italic.png" class="javascriptbutton" alt="Italic" /></a>');
    document.write('<a onclick="insert_in_textarea(\'underline\');" title="Underline"> \
                    <img src="public/images/icons/actions/format-text-underline.png" class="javascriptbutton" alt="Underline" /></a>&nbsp;&nbsp;');

    document.write('<a onclick="insert_in_textarea(\'<p></p>\');" title="Paragraph"> \
                   <img src="public/images/icons/stock/text/stock_styles-paragraph-styles.png" class="javascriptbutton" alt="Paragraph" /></a>');
    document.write('<a onclick="insert_in_textarea(\'<h3></h3>\');" title="Title"> \
                    <img src="public/images/icons/stock/text/stock_text_color_foreground.png" class="javascriptbutton" alt="Title" /></a>');
    document.write('<a onclick="insert_in_textarea(\'ul\');" title="List"> \
                    <img src="public/images/icons/stock/text/stock_list_bullet.png" class="javascriptbutton" alt="List" /></a>');
    document.write('<a onclick="insert_in_textarea(\'quote\');" title="Quote"> \
                    <img src="public/images/icons/stock/image/stock_draw-callouts.png" class="javascriptbutton" alt="Quote" /></a>&nbsp;&nbsp;');

    document.write('<a onclick="insert_in_textarea(\'img\');" title="Image"> \
                    <img src="public/images/icons/mimetypes/image-x-generic.png" class="javascriptbutton" alt="Image" /></a>');
    document.write('<a onclick="insert_in_textarea(\'link\');" title="Hyperlink"> \
                    <img src="public/images/icons/stock/net/stock_hyperlink.png" class="javascriptbutton" alt="Hyperlink" /></a>&nbsp;&nbsp;');

    document.write('<a onclick="insert_in_textarea(\' :)\');" title=":)"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-1.png" class="javascriptbutton" alt=":)" /></a>');
    document.write('<a onclick="insert_in_textarea(\' ;)\');" title=";)"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-3.png" class="javascriptbutton" alt=";)" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :D\');" title=":D"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-6.png" class="javascriptbutton" alt=":D" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :(\');" title=":("> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-4.png" class="javascriptbutton" alt=":(" /></a>');
    document.write('<a onclick="insert_in_textarea(\'sad\');" title=":\'("> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-11.png" class="javascriptbutton" alt=":\'(" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :|\');" title=":|"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-8.png" class="javascriptbutton" alt=":|" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :o\');" title=":o"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-5.png" class="javascriptbutton" alt=":o" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :S\');" title=":S"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-17.png" class="javascriptbutton" alt=":S" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :/\');" title=":/"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-9.png" class="javascriptbutton" alt=":/" /></a>');
    document.write('<a onclick="insert_in_textarea(\' :P\');" title=":P"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-10.png" class="javascriptbutton" alt=":P" /></a>');
    document.write('<a onclick="insert_in_textarea(\' 8)\');" title="8)"> \
                    <img src="/public/images/icons/stock/emoticons/stock_smiley-25.png" class="javascriptbutton" alt="8)" /></a>');