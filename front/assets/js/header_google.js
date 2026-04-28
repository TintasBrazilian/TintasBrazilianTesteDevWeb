$(document).ready(function(){
    $("#buscar").click(function(){
        
        var opcao_busca = $("#opcao_busca").val();
        var parametro = $("#parametro_busca").val();

        if((opcao_busca == "doacao" || opcao_busca == "id_doador") && !parametro.match(/^\d+$/)){
            event.preventDefault();
            alert("Por favor, digite o código corretamente.")
            return false;
        }
    });
});      