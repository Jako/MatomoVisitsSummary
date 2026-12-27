Ext.onReady(function () {
    // Widgets of the type PHP: add the classes and the about logo to the dashboard block
    Ext.each(Ext.query('.matomovisitssummary-widget'), function (element) {
        var widget = Ext.get(element);
        var block = widget.up('.dashboard-block');
        if (block) {
            block.addClass(['dashboard-block-treehillstudio', 'dashboard-block-matomovisitssummary', 'modx' + widget.getAttribute('data-modx')]);
            block.child('.title').appendChild(widget.child('.treehillstudio-widget-about'));
        }
    });
    var about = Ext.select('.dashboard-block-matomovisitssummary .treehillstudio-widget-about');
    about.on('click', function () {
        var msg = '<span style="display: inline-block; text-align: center;">' +
            '&copy; 2013-2022 by <a href="https://chsmedien.de" target="_blank">chsmedien.de</a><br>' +
            '<img src="' + MatomoVisitsSummary.config.assetsUrl + 'img/mgr/treehill-studio.png" srcset="' + MatomoVisitsSummary.config.assetsUrl + 'img/mgr/treehill-studio@2x.png 2x" alt="Treehill Studio" style="margin-top: 10px"><br>' +
            '&copy; 2022-2026 by <a href="https://treehillstudio.com" target="_blank">treehillstudio.com</a></span>';
        Ext.Msg.show({
            title: _('matomovisitssummary') + ' ' + MatomoVisitsSummary.config.version,
            msg: msg,
            buttons: Ext.Msg.OK,
            cls: 'treehillstudio_window',
            width: 358
        });
    });
});
