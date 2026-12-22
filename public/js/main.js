Ext.onReady(function () {
    var user = window.CURRENT_USER || {login: '', uid: '', role: 0} ;

    let mainPanel = Ext.create('Ext.panel.Panel',{
        buttons:[
            {
                xtype: 'button',
                text: 'Выход',
                handler: function () {
                    window.location.href = 'logout.php';
                }
            },
            {
                xtype: 'button',
                text: 'Меню администратора',
                hidden: user.role == 1 || user.role == 2 ? false : true, 
                handler: function () {
                    window.location.href = 'admin.php';
                }
            }
        ]
    })




    Ext.create('Ext.container.Viewport', {
        layout: 'fit',
        items:[mainPanel]
    })
});

