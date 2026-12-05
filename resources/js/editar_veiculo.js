$(document).ready(function(){



 $("#alterar").click(function(){
        if($("#placa").val() == ""|| $("#marca").val() == "" || $("#modelo").val() == ""|| $("#cor").val() == ""
    || $("#ano").val() == ""){
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: 'Por favor, preencha todos os campos.'

            });
            return false;
        }
        let usuario_id = $.cookie('usuario_id');
        let token = $.cookie('token');


        let formData = new FormData();

        formData.append("placa", $("#placa").val());
        formData.append("marca", $("#marca").val());
        formData.append("modelo", $("#modelo").val());
        formData.append("cor", $("#cor").val());
        formData.append("ano", $("#ano").val());
        formData.append("id", $("#id_veiculo").val());
        formData.append("usuario_id", usuario_id);
        formData.append("token", token); 
        

        $.ajax({
            type: "PUT",
            url: "../api/alterar_veiculo",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                if(response.erro == 'n'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Deu Bom',
                        text: 'Veículo alterado com sucesso!'
                    }).then((result) => {
                    if (result.isConfirmed) {
                     window.location.href = "/Tabela_veiculo";}
                });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Ocorreu um erro ao alterar o veículo.'

                    });                  
                }               
            }
        });

    });
});


function deletar_veiculo(id_veiculo){ ;
    let usuario_id = $.cookie('usuario_id');
    let token = $.cookie('token');

    $.ajax({
        type: "delete",
        url: "/api/deletar_veiculo",
        data: {
            id: id_veiculo,
            usuario_id: usuario_id,
            token: token,
        },
        dataType: "json",
        success: function (response) {
            if(response.erro == 'n'){
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: 'Veículo deletado com sucesso'
                 }).then((result) => {
                    if (result.isConfirmed) {
                     window.location.href = "/Tabela_veiculo";}
                });
            }else{
                Swal.fire({
                    icon: 'error',
                    title: 'Erro',
                    text: 'Ocorreu um erro ao deletar o veículo'
                    
                });
            }
        }
    });
}
window.deletar_veiculo = deletar_veiculo;
