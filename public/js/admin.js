Ext.onReady(function () {
    var store = Ext.create('Ext.data.Store', {
        fields: ['id', 'login', 'password', 'role'],
        data: [
            { id: 1, login: 'admin', role: 'Администратор' },
            { id: 2, login: 'ivan',  role: 'Пользователь' },
            { id: 3, login: 'olga',  role: 'Пользователь' }
        ]
    });

    var formPanel = Ext.create('Ext.form.Panel', {
        title: 'Данные пользователя',
        flex: 1,
        bodyPadding: 10,
        defaults: {
            anchor: '100%',
            labelWidth: 70
        },
        items: [
            { xtype: 'hiddenfield', name: 'id' },      // name = поле в record
            { xtype: 'textfield', name: 'login', fieldLabel: 'Логин' },
            { xtype: 'textfield', name: 'role',  fieldLabel: 'Роль' }
        ],
        buttons: [
            {
                text: 'Сохранить в грид',
                handler: function () {
                    var form = this.up('form').getForm();
                    var record = form.getRecord(); // record, загруженный через loadRecord()

                    if (!record) {
                        Ext.Msg.alert('Ошибка', 'Сначала выберите строку в гриде.');
                        return;
                    }

                    form.updateRecord(record); // значения из формы -> обратно в record
                    // грид обновится автоматически, т.к. он показывает данные этого store/record
                }
            }
        ]
    });

    var changeDataWindow = Ext.create('Ext.window.Window',{
        modal: true,
        resizable: false,
        items:[
            formPanel
        ]

    });

    var gridPanel = Ext.create('Ext.grid.Panel', {
        title: 'Список пользователей',
        titleAlign: 'center',
        store: store,
        selModel: Ext.create('Ext.selection.CheckboxModel', {
            mode: 'SINGLE',
            allowDeselect: true
        }),
        columns: {
            defaults:{
                align: 'center'
            },
            items:[
                { text: 'ID',    dataIndex: 'id',    width: 60 },
                { text: 'Логин', dataIndex: 'login', flex: 1 },
                { text: 'Роль',  dataIndex: 'role',  flex: 1 },
            ]
        },
        // listeners: {
        //     selectionchange: function (selModel, selected) {
        //         var record = selected[0]; // выбранная запись
        //         console.log(record);

        //         if (record) {
        //             formPanel.getForm().loadRecord(record); // record -> поля формы
        //         }
        //     }
        // },
        buttons:[
            '->',            
            {
                xtype: 'logoutbutton',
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
                    formPanel.getForm().loadRecord(selectedRecord);
                    console.log(selectedRecord);
                    changeDataWindow.show(); 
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
