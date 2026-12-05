$(document).ready(function(){


});

function deletar_colaborador(id_colaborador){ ;
    let usuario_id = $.cookie('usuario_id');
    let token = $.cookie('token');

    $.ajax({
        type: "delete",
        url: "/api/deletar_colaborador",
        data: {
            id_colaborador: id_colaborador,
            usuario_id: usuario_id,
            token: token,
        },
        dataType: "json",
        success: function (response) {
            if(response.erro == 'n'){
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: 'Colaborador deletado com sucesso'
                 }).then((result) => {
                    if (result.isConfirmed) {
                     window.location.href = "/PainelGeral";}
                });
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Ocorreu um erro ao deletar o colaborador'
                    
                });
            }
        }
    });
}

window.deletar_colaborador = deletar_colaborador;
