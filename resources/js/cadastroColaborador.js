$(document).ready(function(){

    $("#salvarCadastrar").click(function(){
        if($("#nome").val() == ""|| $("#nif").val() == "" || $("#email").val() == ""||
         $("#telefone").val() == ""|| $("#departamento").val() == ""|| $("#situacao").val() == ""
          || $("#saida_almoço").val() == "" || $("#volta_almoço").val() == ""){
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


        formData.append("email", $("#email").val());
        formData.append("nome", $("#nome").val());
        formData.append("departamento", $("#departamento").val());
        formData.append("telefone", $("#telefone").val());
        formData.append("situacao", $("#situacao").val());
        formData.append("nif", $("#nif").val());
        formData.append("saida_almoço", $("#saida_almoço").val());
        formData.append("volta_almoço", $("#volta_almoço").val());
        formData.append("usuario_id", usuario_id);
        formData.append("token", token); 
        

        $.ajax({
            type: "POST",
            url: "../api/salvar_colaborador",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                console.log(response);
                if(response.erro == 'n'){
                    Swal.fire({
                        icon: 'success',
                        title: 'Deu Bom',
                        text: 'Colaborador cadastrado com sucesso!'
                    })
                }else{
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Ocorreu um erro ao cadastrar o colaborador.'

                    });                  
                }               
            }
        });

    });
});