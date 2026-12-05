$(document).ready(function(){

 $("#alterar").click(function(){
        if($("#nome").val() == ""|| $("#nif").val() == "" || $("#email").val() == ""|| $("#telefone").val() == ""
    || $("#departamento").val() == ""|| $("#situacao").val() == ""|| $("#saida_almoco").val() == "" || $("#volta_almoco").val() == ""){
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

        formData.append("nome", $("#nome").val());
        formData.append("nif", $("#nif").val());
        formData.append("email", $("#email").val());
        formData.append("telefone", $("#telefone").val());
        formData.append("departamento", $("#departamento").val());
        formData.append("situacao", $("#situacao").val());
        formData.append("saida_almoco", $("#saida_almoco").val());
        formData.append("volta_almoco", $("#volta_almoco").val());
        formData.append("id", $("#id_colaborador").val());
        formData.append("usuario_id", usuario_id);
        formData.append("token", token); 
        

        $.ajax({
            type: "PUT",
            url: "../api/alterar_colaborador",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                if(response.erro == 'n'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Deu Bom',
                        text: 'Colaborador alterado com sucesso!'
                    }).then((result) => {
                    if (result.isConfirmed) {
                     window.location.href = "/PainelGeral";}
                });
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Ocorreu um erro ao alterar o colaborador.'

                    });                  
                }               
            }
        });

    });
});
