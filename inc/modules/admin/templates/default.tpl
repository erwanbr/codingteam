    <h1><?=i18n('Administration');?></h1>
    <p><?=i18n('Welcome on the CodingTeam administration panel.');?></p>

    <table style="width: 100%;margin-top: 20px;">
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