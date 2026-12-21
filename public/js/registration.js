Ext.onReady(function () {

    Ext.create('Ext.container.Viewport', {
        layout: {
            type: 'vbox',
            align: 'center',
            pack: 'center'
        },
        items: [{
            xtype: 'form',
            title: 'Регистрация',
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
                    emptyText: 'Введите пароль',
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
                    fieldLabel: 'Повтор пароля',
                    name: 'password2',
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
                    boxLabel: 'Показать пароль',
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
                },
                {
                    xtype: 'component',
                    margin: '10 0 0 0 ',
                    style: 'text-align: center;',
                    html: 'Уже есть аккаунт? <a href="/index.php"> Войти </a>'
                }
            ],
            buttonAlign: 'center',
            buttons: [
                {
                    text: 'Зарегистрироваться',
                    handler: function () {
                        let registration_form = this.up('form');
                        if (registration_form.isValid()) {
                            registration_form.submit({
                                url: 'api/register.php',
                                success: function (form, action) {
                                    let result = action.result ? action.result : {};
                                    Swal.fire({
                                        title: "Успешно", 
                                        icon: "success", 
                                        text: result.message ? result.message : 'Регистрация выполнена.'
                                    });
                                },
                                failure: function (form, action) {
                                    let result = action.result ? action.result : {};
                                    Swal.fire({
                                        title: "Ошибка", 
                                        icon: "error", 
                                        text: result.message ? result.message : 'Ошибка регистрации!'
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
