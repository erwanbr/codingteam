    <h1><?=i18n('Administration');?></h1>
    <p><?=i18n('Welcome on the CodingTeam administration panel.');?></p>

    <h2><?=i18n('Server');?></h2>
    <table style="width: 100%;">
      <thead>
        <tr>
          <th style="width: 30%;"><?=i18n('Server informations');?></th>
          <th><?=i18n('Value');?></th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><?=i18n('CodingTeam version');?></td>
          <td><em><?=$version;?></em></td>
        </tr>
        <tr>
          <td><?=i18n('Base directory');?></td>
          <td><em><?=CT_BASEDIR;?></em></td>
        </tr>
        <tr>
          <td><?=i18n('Base URL');?></td>
          <td><em><?=CT_BASEURL;?></em></td>
        </tr>
        <tr>
          <td><?=i18n('Server identification');?></td>
          <td><?=$server;?></td>
        </tr>
      </tbody>
    </table>

    <p>&nbsp;</p>

    <h2><?=i18n('Maintenance');?></h2>
    <p><?=i18n('You can clear the cache to force views to be regenerated and'.
               ' avoid potential problems.');?></p>

    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p style="float: left;">
        <input type="hidden" name="action" value="clean-xhtml" />
        <input type="submit" value="<?=i18n('Clear XHTML cache');?>" />
        <br />
        <?=$nb_xhtml;?>
      </p>
    </form>

    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p style="padding-left: 20px;float: left;">
        <input type="hidden" name="action" value="clean-rss" />
        <input type="submit" value="<?=i18n('Clear RSS cache');?>" />
        <br />
        <?=$nb_rss;?>
      </p>
    </form>

    <form action="<?=getURLbyTags($this->page);?>" method="post">
      <p style="padding-left: 20px;float: left;">
        <input type="hidden" name="action" value="clean-atom" />
        <input type="submit" value="<?=i18n('Clear ATOM cache');?>" />
        <br />
        <?=$nb_atom;?>
      </p>
    </form>