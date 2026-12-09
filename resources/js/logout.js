$(document).ready(function() {

    $('#sair').click(function() {
        $.ajax({
            url: '../api/logout',
            type: 'POST',
            data: {
                token: $.cookie('token'),
                usuario_id: $.cookie('usuario_id')
            },
            success: function(response) {
                console.log(response);
                if(response.erro =='n'){
                    $.removeCookie('token');
                    $.removeCookie('usuario_id');
                    Swal.fire({
                        icon: 'success',
                        title: 'Sucesso',
                        text: 'Logout realizado com sucesso!'
                    });
                    setTimeout(function() {
                        window.location.href = '../Login'
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message
                    });
                }
            }
        });

    });

});