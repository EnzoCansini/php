const botaoSenha = document.querySelector("#botaoSenha")
botaoSenha.addEventListener("click", ativarSenha)

function ativarSenha(){
    const revelaSenha = document.querySelector("#floatingPassword")
    const zoio = document.querySelector("#iconEye")
    if(revelaSenha.type == "password"){
    console.log(revelaSenha.type)
    revelaSenha.type = "Text"
    zoio.class = "bi bi-eye-fill"

} else{
        revelaSenha.type = "password"
        zoio.class = "bi bi-eye-slash"
    }
}