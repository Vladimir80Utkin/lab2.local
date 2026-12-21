Ext.onReady(function () {
    console.log(window.CURRENT_USER);


    var user = window.CURRENT_USER || { id: 0, login: 'Пользователь', prava: 0 };
    var roleText = (user.prava === 1) ? 'Администратор' : 'Пользователь';

    var actionButtons = [];

    if (user.prava === 1) {
        actionButtons.push({
            text: 'Страница администратора',
            handler: function () {
                window.location.href = 'admin.php';
            }
        });
    }

    actionButtons.push({
        text: 'Выйти',
        handler: function () {
            window.location.href = 'logout.php';
        }
    });

    var toolbar = Ext.create('Ext.toolbar.Toolbar', {
        margin: '0 0 10 0',
        items: [
            {
                xtype: 'tbtext',
                text: '<span style="font-size:16px; font-weight:bold;">Главная страница</span>'
            },
            '->'
        ].concat(actionButtons)
    });

    var userInfoPanel = Ext.create('Ext.panel.Panel', {
        title: 'Информация о пользователе',
        margin: '0 0 10 0',
        bodyPadding: 15,
        html:
            '<div style="font-size:14px; line-height:1.8;">' +
                '<b>Логин:</b> ' + Ext.String.htmlEncode(String(user.login)) + '<br>' +
                '<b>ID:</b> ' + Ext.String.htmlEncode(String(user.id)) + '<br>' +
                '<b>Роль:</b> ' + Ext.String.htmlEncode(roleText) +
            '</div>'
    });

    var store = Ext.create('Ext.data.Store', {
        fields: ['id', 'action', 'date', 'status'],
        data: [
            { id: 1, action: 'Вход в систему', date: '21.12.2026 10:15', status: 'Успешно' },
            { id: 2, action: 'Просмотр главной страницы', date: '21.12.2026 10:16', status: 'Успешно' },
            { id: 3, action: 'Проверка данных', date: '21.12.2026 10:20', status: 'Выполнено' }
        ]
    });

    var grid = Ext.create('Ext.grid.Panel', {
        title: 'Журнал действий',
        store: store,
        flex: 1,
        minHeight: 200,
        columnLines: true,
        viewConfig: {
            stripeRows: true,
            enableTextSelection: true
        },
        columns: [
            { text: 'ID', dataIndex: 'id', width: 60 },
            { text: 'Действие', dataIndex: 'action', flex: 1, minWidth: 180 },
            { text: 'Дата', dataIndex: 'date', width: 160 },
            { text: 'Статус', dataIndex: 'status', width: 120 }
        ]
    });

    Ext.create('Ext.container.Viewport', {
        layout: {
            type: 'vbox',
            align: 'stretch'
        },
        padding: 10,
        items: [
            toolbar,
            userInfoPanel,
            grid
        ]
    });
});