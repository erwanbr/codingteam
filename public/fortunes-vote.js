function vote_fortune(id, vote)
{
    if (vote != 'good' && vote != 'bad')
        return;

    var object = null;
    if (window.XMLHttpRequest)
        object = new XMLHttpRequest();
    else if (window.ActiveXObject)
        object = new ActiveXObject('Microsoft.XMLHTTP');

    xmlHTTP = object;

    if (xmlHTTP != null)
    {
        var url = 'http://'+location.host+'/jabber/fortunes/vote/'+id+'/'+vote;

        xmlHTTP.open('GET', url, true);
        xmlHTTP.send(null);

        var score_element = document.getElementById('score-'+id);

        if (isNaN(score_element.innerHTML))
          return;

        var val = parseInt(score_element.innerHTML)

        if (vote == 'good')
          newscore = val + 1;
        else
          newscore = val - 1;

        score_element.innerHTML = '<strong>' + newscore + '</strong>';
    }
}