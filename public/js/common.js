Ext.namespace("App");

Ext.apply(Ext.form.field.VTypes,{
    login: function (value) {
        return /^[a-zA-Z0-9_]{3,16}$/.test(value);
    },
    loginText: 'Латинские символы, цифры и подчеркивание, 3-16 символа',

    password: function (value) {
        return value.length >= 6;
    },
    passwordText: 'Пароль не может быть короче 6 символов'
});

Ext.define('App.button.LogoutButton',{
    extend: 'Ext.button.Button',
    alias: 'widget.logoutbutton',
    text: 'Выход',
    handler:function(){
        window.location.href = "logout.php";
    }
});