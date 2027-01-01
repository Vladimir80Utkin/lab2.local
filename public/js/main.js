Ext.onReady(function () {

    Ext.TaskManager.start({
        interval: 50000,
        run: function () {
            Ext.Ajax.request({url: '/api/activity.php'});
        }
    });

    var user = window.CURRENT_USER || { id: 0, login: '', role: 0, reg_date: '', reg_time: '' };

    function roleName(role) {
        if (role === 1) { return 'Администратор'; }
        return 'Пользователь';
    }

    var profilePanel = Ext.create('Ext.form.Panel', {
        title: 'Профиль',
        bodyPadding: '0 0 20 0',
        defaults: {
            anchor: '100%',
            labelAlign: 'top',
            padding: '10'
        },
        items: [
            { 
                xtype: 'displayfield',
                fieldLabel: 'Дата регистрации',
                name: 'reg_date',
                value: user.reg_date 
            },
            { 
                xtype: 'displayfield', 
                fieldLabel: 'Время регистрации',    
                name: 'reg_time',    
                value: user.reg_time 
            },
            { 
                xtype: 'displayfield', 
                fieldLabel: 'Логин', 
                name: 'login', 
                value: user.login 
            },
            { 
                xtype: 'displayfield', 
                fieldLabel: 'Роль', 
                name: 'role',  
                value: roleName(user.role) 
            }
        ]
    });

    var changeLoginForm = Ext.create('Ext.form.Panel', {
        bodyPadding: 15,
        defaults: { anchor: '100%', labelWidth: 110, msgTarget: 'under' },
        items: [
            {
                xtype: 'textfield',
                name: 'login',
                fieldLabel: 'Новый логин',
                allowBlank: false,
                vtype: 'login',
                maskRe: /[a-zA-Z0-9_]/,
                maxLength: 16,
                value: user.login
            }
        ],
        buttons: [
            {
                text: 'Сохранить',
                handler: function () {
                    var form = this.up('form').getForm();
                    if (!form.isValid()) { return; }

                    form.submit({
                        url: 'api/change_login.php',
                        success: function (form, action) {
                            var result = action.result || {};
                            var newLogin = result.login || form.findField('login').getValue();

                            user.login = newLogin;
                            profilePanel.getForm().findField('login').setValue(newLogin);

                            changeLoginWindow.hide();
                            Swal.fire({
                                title: 'Успешно',
                                icon: 'success',
                                text: result.message || 'Логин изменён!'
                            });
                        },
                        failure: function (form, action) {
                            var result = action.result || {};
                            Swal.fire({
                                title: 'Ошибка',
                                icon: 'error',
                                text: result.message || 'Не удалось изменить логин!'
                            });
                        }
                    });
                }
            }
        ]
    });

    var changeLoginWindow = Ext.create('Ext.window.Window', {
        title: 'Смена логина',
        modal: true,
        resizable: false,
        closeAction: 'hide',
        layout: 'fit',
        items: [changeLoginForm]
    });

    var changePasswordForm = Ext.create('Ext.form.Panel', {
        width: 380,
        bodyPadding: 15,
        defaults: { 
            anchor: '100%', 
            labelWidth: 130, 
            msgTarget: 'under',
        },
        items: [
            {
                xtype: 'textfield',
                name: 'current_password',
                fieldLabel: 'Текущий пароль',
                inputType: 'password',
                emptyText: 'Введите текущий пароль',
                allowBlank: false
            },
            {
                xtype: 'checkbox',
                boxLabel: 'Показать текущий пароль',
                submitValue: false,
                margin: '0 0 20 0',
                listeners:{
                    change: function (_this, newValue, oldValue, eOpts) {
                        if (newValue == true) { this.up('form').down('[name=current_password]').inputEl.dom.type = 'text'; }
                        else{ this.up('form').down('[name=current_password]').inputEl.dom.type = 'password'; }
                    }
                }
            },
            {
                xtype: 'textfield',
                name: 'password',
                fieldLabel: 'Новый пароль',
                inputType: 'password',
                emptyText: 'Введите новый пароль',
                vtype: 'password',
                listeners: {
                    change: function () {
                        let password2_field = this.up('form').down('[name=password2]');
                        if(password2_field && password2_field.getValue()){
                            password2_field.validate();
                        }
                    }
                }
            },
            {
                xtype: 'textfield',
                name: 'password2',
                fieldLabel: 'Повтор пароля',
                inputType: 'password',
                emptyText: 'Повторите пароль',
                submitValue: false,
                validator: function (value) {
                    let password = this.up('form').down('[name=password]').getValue();
                    if (value == password) { return true; }
                    else{ return 'Пароли не совпадают!'; }
                }
            },
             {
                xtype: 'checkbox',
                boxLabel: 'Показать новый пароль',
                submitValue: false,
                listeners:{
                    change: function (_this, newValue, oldValue, eOpts) {
                        if (newValue == true) {
                            this.up('form').down('[name=password]').inputEl.dom.type = 'text';
                            this.up('form').down('[name=password2]').inputEl.dom.type = 'text';
                        }
                        else{
                            this.up('form').down('[name=password]').inputEl.dom.type = 'password';
                            this.up('form').down('[name=password2]').inputEl.dom.type = 'password';
                        }
                    }
                }
            }
        ],
        buttons: [
            {
                text: 'Сменить пароль',
                handler: function () {
                    var form = this.up('form').getForm();
                    if (!form.isValid()) { return; }

                    form.submit({
                        url: 'api/change_password.php',
                        success: function () {
                            form.reset();
                            changePasswordWindow.hide();
                            Swal.fire({
                                title: 'Успешно',
                                icon: 'success',
                                text: 'Пароль изменён!'
                            });
                        },
                        failure: function (form, action) {
                            var result = action.result || {};
                            Swal.fire({
                                title: 'Ошибка',
                                icon: 'error',
                                text: result.message || 'Не удалось изменить пароль!'
                            });
                        }
                    });
                }
            }
        ]
    });

    var changePasswordWindow = Ext.create('Ext.window.Window', {
        title: 'Смена пароля',
        modal: true,
        resizable: false,
        closeAction: 'hide',
        layout: 'fit',
        items: [changePasswordForm]
    });

    // --- Главная панель ---
    var mainPanel = Ext.create('Ext.panel.Panel', {
        width: 620,
        bodyPadding: 10,
        layout: { type: 'vbox', align: 'stretch' },
        items: [profilePanel],
        buttons: [
            '->',
            {
                xtype: 'button',
                text: 'Сменить логин',
                handler: function () {
                    changeLoginForm.getForm().findField('login').setValue(user.login);
                    changeLoginWindow.show();
                }
            },
            {
                xtype: 'button',
                text: 'Сменить пароль',
                handler: function () {
                    changePasswordForm.getForm().reset();
                    changePasswordWindow.show();
                }
            },
            {
                xtype: 'button',
                text: 'Меню администратора',
                hidden: user.role !== 1,          // в Ext JS 4 — hidden, а не hide
                handler: function () {
                    window.location.href = 'admin.php';
                }
            },
            '->',
            {
                xtype: 'logoutbutton',
            }
        ]
    });

    Ext.create('Ext.container.Viewport', {
        layout: { type: 'vbox', align: 'center', pack: 'center' },
        items: [mainPanel]
    });

});