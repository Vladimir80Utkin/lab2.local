Ext.onReady(function () {

    Ext.create('Ext.container.Viewport', {
        layout: {
            type: 'vbox',
            align: 'center',
            pack: 'center'
        },
        items: [{
            xtype: 'form',
            title: 'Авторизация',
            titleAlign: 'center',
            width: 380,
            bodyPadding: 20,
            frame: true,
            defaultType: 'textfield',
            defaults: {
                anchor: '100%',
                labelWidth: 100,
                msgTarget: 'under',
                allowBlank: false
            },

            items: [
                {
                    fieldLabel: 'Логин',
                    name: 'login',
                    emptyText: 'Введите логин',
                    vtype: 'login',
                    maskRe: /[a-zA-Z0-9_]/,
                    maxLength: 16
                    
                },
                {
                    fieldLabel: 'Пароль',
                    name: 'password',
                    inputType: 'password',
                    vtype: 'password',
                    emptyText: 'Введите пароль'
                },
                {
                    xtype: 'checkbox',
                    boxLabel: 'Показать пароль',
                    submitValue: false,
                    listeners:{
                        change: function (_this, newValue, oldValue, eOpts ) {
                            if (newValue == true) { this.up('form').down('[name=password]').inputEl.dom.type = 'text'; }
                            else{ this.up('form').down('[name=password]').inputEl.dom.type = 'password'; }
                        }
                    }
                },
                {
                    xtype: 'component',
                    margin: '10 0 0 0',
                    style: 'text-align: center;',
                    html: 'Нет аккаунта? <a href = "/registration.php">Зарегистрироваться</a>'
                }
            ],
            buttonAlign: 'center',
            buttons: [
                {
                    text: 'Войти',
                    handler:function () {
                        let authorization_form = this.up('form');
                        if (authorization_form.isValid()) {
                            authorization_form.submit({
                                url: 'api/login.php',
                                success: function (form, action) {
                                    let result = action.result ? action.result : {};
                                    Swal.fire({
                                        title: "Успешно", 
                                        icon: "success", 
                                        text: result.message ? result.message : 'Регистрация выполнена.'
                                    });
                                    window.location.href = 'main.php';
                                },
                                failure: function (form, action) {
                                    let result = action.result ? action.result : {};
                                    Swal.fire({
                                        title: "Ошибка", 
                                        icon: "error", 
                                        text: result.message ? result.message : 'Ошибка авторизации!'
                                    });
                                }
                            })
                        }
                    }
                }
            ]
        }]
    });
});
