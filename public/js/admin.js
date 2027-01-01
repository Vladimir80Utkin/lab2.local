Ext.onReady(function () {

    Ext.TaskManager.start({
        interval: 5000,
        run: function () {
            users_store.load();
            Ext.Ajax.request({url: '/api/activity.php'});
        }
    });

    var users_store = Ext.create('Ext.data.Store', {
        fields: ['id', 'login', 'role', 'online', 'last_act', 'reg_date'],
        proxy:{
            type: 'ajax',
            url: 'api/users_store.php',
            reader:{
                type: 'json',
                root: 'users',
                successProperty: 'success',
                messageProperty: 'message'
            },
            listeners: {
                exception: function (proxy, response) {
                    var message = "Не удалось загрузить список пользоваетелй!";
                    try {
                        let response_text = Ext.decode(response.responseText); 
                        if (response_text && response_text.message) { message = response_text.message; }
                    } 
                    catch (error) {}
                    Swal.fire({ title: 'Ошибка', icon: 'error', text: message});
                }
            }
        },
        autoLoad: true,
    });

    var roles_store = Ext.create('Ext.data.Store', {
        fields: ['role', 'name'],
        data: [
            { role: 0, name: 'Пользователь' },
            { role: 1, name: 'Администратор' }
        ]
    });

    var formPanel = Ext.create('Ext.form.Panel', {
        flex: 1,
        bodyPadding: 10,
        defaults: {
            anchor: '100%',
            labelWidth: 70
        },
        items: [
            { 
                xtype: 'displayfield', 
                name: 'id',
                fieldLabel: 'ID',
                submitValue: true
            },
            { 
                xtype: 'textfield', 
                name: 'login', 
                fieldLabel: 'Логин' 
            },
            { 
                xtype: 'combobox',
                store: roles_store,
                name: 'role',  
                fieldLabel: 'Роль',
                displayField: 'name',
                valueField: 'role'
            }
        ],
        buttonAlign: 'center',
        buttons: [
            {
                text: 'Сохранить изменения',
                handler: function () {
                    var form = this.up('form').getForm();
                    if (!form.isValid()) { return; }

                    form.submit({
                        url: 'api/admin_update_user.php',

                        success: function () {
                            changeDataWindow.hide();
                            users_store.load();
                            Swal.fire({ title: 'Успешно', icon: 'success', text: 'Данные обновлены.' });
                        },
                        failure: function (form, action) {
                            var result = action.result || {};
                            Swal.fire({ title: 'Ошибка', icon: 'error', text: result.message || 'Не удалось сохранить!' });
                        }
                    }); 
                }
            }
        ]
    });

    var changeDataWindow = Ext.create('Ext.window.Window',{
        title: 'Данные пользователя',
        modal: true,
        closeAction: 'hide',
        resizable: false,
        items:[formPanel]

    });

    var gridPanel = Ext.create('Ext.grid.Panel', {
        title: 'Список пользователей',
        titleAlign: 'center',
        store: users_store,
        viewConfig: {
            loadMask: false
        },
        selModel: Ext.create('Ext.selection.CheckboxModel', {
            mode: 'SINGLE',
            allowDeselect: true
        }),
        columns: {
            defaults:{
                align: 'center'
            },
            items:[
                { 
                    text: 'ID',
                    dataIndex: 'id',
                    width: 60
                },
                { 
                    text: 'Логин', 
                    dataIndex: 'login', 
                    flex: 1 
                },
                { 
                    text: 'Статус', 
                    dataIndex: 'online', 
                    flex: 1,
                    renderer: function(value){
                        if (value === 1) { return '<span style = "color: green;"> online </span>'; }
                        else return '<span style = "color: red;"> offline </span>';
                    }

                },
                { 
                    text: 'Последняя активность',  
                    dataIndex: 'last_act',  
                    flex: 1 
                },
                { 
                    text: 'Роль',  
                    dataIndex: 'role',  
                    flex: 1,
                    renderer: function(value){
                        if (value === 1) { return 'Администратор'; }
                        else if (value === 0) { return 'Пользователь'; }
                        return 'Отсутствует';;
                    }
                },
                { 
                    text: 'Дата регистрации',  
                    dataIndex: 'reg_date',  
                    flex: 1 
                },
            ]
        },
        buttons:[
            {
                xtype: 'button',
                text: 'Назад',
                handler: function (){
                    window.history.back();
                }
            },
            '->',            
            {
                xtype: 'button',
                text: 'Изменить',
                handler: function (){

                    let selectedRecords = gridPanel.getSelectionModel().getSelection();
                    if(selectedRecords.length < 1){
                        Swal.fire({
                            title: "Ошибка", 
                            icon: "error", 
                            text: 'Сначала выберите пользователя для редактирования!'
                        });
                        return;                        
                    }

                    let selectedRecord = selectedRecords[0];
                    formPanel.getForm().reset(true); 
                    formPanel.getForm().loadRecord(selectedRecord);
                    changeDataWindow.show(); 

                    console.log(users_store);
                    console.log(selectedRecord);                    
                }
            },
            '->',
            { xtype: 'logoutbutton' }
        ],
    });


    Ext.create('Ext.container.Viewport', {
        layout: 'fit',
        padding: 30,
        items: [gridPanel]
    });
});
