// TRATANDO O ERRO
let relogio =  document.getElementById("relogio"); //Assim podendo ser usada em todo o código/GLOBAL

if(relogio){

    setInterval(() => { 
                    horario(relogio);}
                                , 1000); //chamar a função a cada 1s
    horario(relogio);  //chamada que retornara o parametro para a função

}

function horario(elemento){
    
    //obj do tipo Date - usada para mostrar valores de tempo
    let H = new Date();
    let hora = H.getHours();
    let min = H.getMinutes();
    let s = H.getSeconds();

    //padStart() - Completa o inicio de um texto/dado até atingir o tamanho definido, tmabem existe o padEnd()
                    //ATENÇÂO - SÓ FUNCIONA COM STRING
    hora = hora.toString().padStart(2,'0'); // (Quantos caracteres a string tera no total ,  'Valor que preenchera')
    min = min.toString().padStart(2,'0');
    s = s.toString().padStart(2,'0');

    let f = hora +":"+ min + ":" + s ;
    
    elemento.textContent = f;//Adicona Valor do elemento

};


let date =  document.getElementById("data"); //Assim podendo ser usada em todo o código/GLOBAL

if(date){

    setInterval(() => { 
                    data(date);}
                                , 1000); //chamar a função a cada 1s
    data(date);  //chamada que retornara o parametro para a função

}

function data(elemento){

        //obj do tipo Date - usada para mostrar valores de tempo
    let D = new Date();
    let data = D.getDate();
    let mes = D.getMonth();
    let ano = D.getFullYear();

    //padStart() - Completa o inicio de um texto/dado até atingir o tamanho definido, tmabem existe o padEnd()
                    //ATENÇÂO - SÓ FUNCIONA COM STRING
    data = data.toString().padStart(2,'0'); // (Quantos caracteres a string tera no total ,  'Valor que preenchera')
    mes = mes.toString().padStart(2,'0');
    ano = ano.toString();

    let f = data+"/"+ mes + "/" + ano ;
    
    elemento.textContent = f;//Adicona Valor do elemento
};
/*---------------------------------------------------------------------------------------------------*/

var check = document.getElementById("checkNome");//checkBox

if(check){
    nomeSocial();
}

function nomeSocial(){

    var campo = document.getElementById("nomeSocial");//Campo

    check.addEventListener("change", () => {
        if(check.checked){
            campo.disabled = false;
            campo.setAttribute("placeholder", "Digite aqui");
        }
        else{
            campo.disabled = true;
            campo.removeAttribute("placeholder");
            if(campo.value == "Não Informado"){
                campo.value = "Não Informado"
            }
            else{
                campo.value=""
            };
            
        }
    });
};


//O evento getElementsByClassName retorna um array então o certo é checar todos os elementos
// Para texto usar innerText não value

var btn = document.getElementById("alterarDados");

if(btn){
    alterarDados();
}

function alterarDados(){

    var campos = document.getElementsByClassName("new-type");

    btn.addEventListener("click", () =>{    
        
            if(btn.innerText == "Editar") {

                for (let i = 0; i < campos.length; i++) {
                    campos[i].readOnly = false;
                    campos[i].required = true;
                    campos[i].style.background = "#ffffff"
                }

                btn.innerText = "Salvar alterações";
                btn.style.background = "#279e37";
            } 
            else{

                for (let i = 0; i < campos.length; i++) {
                    campos[i].readOnly = true;
                    campos[i].required = false;
                    campos[i].style.background = "#f8faf8"
                }

                btn.innerText = "Editar";
    
                
            }
    });

};

/*-----------------------------------------------------------------------------------------*/

//MASCARAS

function mascaras(){
    $('#cpf').mask('000.000.000-00');
    $('#fone').mask('(00) 0 0000-0000');
    $('#crpPsi').mask('00/000000000');
}

/*-----------------------------------------------------------------------------------------*/

//ERRO NO LOGIN
function logarSalus(){

        let usuario = $("#inputuser").val();
        let snh = $("#inputsenha").val();
        let user = $("#usuarioLogin").val();


        if(usuario == "" && snh == ""){

            var us = document.getElementsByClassName("inpLogin");
            var legend = document.getElementsByClassName("legendLogin");
            var msgerro = document.getElementById("msgerro");

            msgerro.innerText = "Preencha os campos obrigatórios";

            
            for(var i = 0; i < us.length; i++){
                legend[i].classList.add("legendErro");
                us[i].classList.add("msgDeErro");
            }                       
        }else{
	   
       $.ajax({
          url  : '../loginUsu/login.php', // destino de envio
          type : 'post', //metódo

          //Envio
          data : {

                //variavel que receberá no php :  variavel do js
                user : usuario,
		        senha : snh,
                tpuser : user },
                //variaveis enviadas
		        datatype: 'json',
                success: function(retorno)// parâmetro - dado que será retornado
	             {  
                    retorno = JSON.parse(retorno);
                    
                    if(retorno == "../salusAluno/salusHome.php"){

                        window.location.href = retorno;
                    }
                    else if(retorno == "../salusPsi/salusHome.php"){
                            window.location.href = retorno;
                    }
                    else{

                        var us = document.getElementsByClassName("inpLogin");
                        var legend = document.getElementsByClassName("legendLogin");
                        var msgerro = document.getElementById("msgerro");

                            msgerro.innerText = retorno;

                            for(var i = 0; i < us.length; i++){

                                legend[i].classList.add("legendErro");
                                us[i].classList.add("msgDeErro");

                                us[i].addEventListener("input", ()=>{

                                    setTimeout(()=>{ 
                                    
                                    msgerro.innerText = "";
                                    for(var i = 0; i < us.length; i++){
                                    us[i].classList.remove("msgDeErro");
                                    legend[i].classList.remove("legendErro");

                                    }},300);
                                })
                            }
                            
                            us.addEventListener("click", ()=>{
                                
                                msgerro.innerText = "";
                                for(var i = 0; i < us.length; i++){
                                us[i].classList.remove("msgDeErro");
                            }
                            })
                        }
        
                 },
                error: function(cod, textStatus, msg) // caso não seja executado, procurará este item e retornará sempre 3 variaveis 
	             {
                   alert("Houve um erro na comunicação com servidor \n"+cod+"\n"+textStatus+"\n"+msg);
                 }		  
	        })};
}////////////////////////////////////////////////////////////////////////////////
//FUNÇÂO DE REDIRECIONAMENTO

    var tm = document.getElementById("time");

    if(tm){
        contar()
    }

    function contar(){

        let tempo = 5;

        tm.innerHTML = tempo;

        let intervalo = setInterval(() => {

            tempo--;

            tm.innerHTML = tempo;

            if(tempo <= 0){

                clearInterval(intervalo);

                window.location.href = "../loginUsu/loginAluno.php";

            }

        }, 1000);

    }

    function logOff(){

        let logoff = document.getElementById("Logoff");

        if( logoff.style.display == 'none'){
            logoff.style.display = 'flex'
        }
        else{
            logoff.style.display = 'none';
        }
    }

function marcarConsulta(){

        let idP = document.getElementById("idP").value;
        let idH = document.getElementById("idH").value;
        let idAl = document.getElementById("idAl").value;

        $.ajax({
            url  : 'agendar.php', // destino de envio
            type : 'post', //metódo

            //Envio
            data : {

                //variavel que receberá no php :  variavel do js
                idPsi : idP,
                idHor: idH,
                idAluno: idAl},

                //tipo
            datatype: 'json',

            success: function(retorno)// parâmetro - dado que será retornado
            {   
                retorno = JSON.parse(retorno);

                if(retorno == "Consulta agendada!"){
                      
                    window.location.href = "perfilpsi.php";               
                }
            },
                
            error: function(cod, textStatus, msg) // caso não seja executado, procurará este item e retornará sempre 3 variaveis 
            {
                alert("Houve um erro na comunicação com o servidor \n"+cod+"\n"+textStatus+"\n"+msg);
            }		
    });
    }

function fotoperfil(){

    // Pega o input type="file"
    let btn = document.getElementById("btnfoto");

    // Dispara quando o usuário seleciona uma imagem
    btn.addEventListener("change", ()=>{

        // Pega o primeiro arquivo selecionado
        let img = btn.files[0];

        // Cria um objeto próprio para envio de arquivos
        let formData = new FormData();

        // Adiciona o arquivo ao FormData
        // "arq" será o nome recebido no PHP:
        // $_FILES['arq']
        formData.append("arq", img);

        // Requisição Ajax
        $.ajax({

            // Arquivo PHP que receberá a imagem
            url: '../image/Perfil/perfil.php',

            // Método de envio
            type: 'POST',

            // Dados enviados
            data: formData,

            // Impede o jQuery de transformar o FormData em texto
            processData: false,

            // Permite que o navegador defina o Content-Type correto
            contentType: false,

            // Executado quando o PHP responde
            success: function(retorno){

                retorno= JSON.parse(retorno);
                if(retorno == 'Imagem salva'){
                    location.reload();
                }
            },

            // Executado quando ocorre algum erro
            error: function(cod, textStatus, msg){

                alert(
                    "Houve um erro na comunicação com o servidor\n" +
                    cod + "\n" +
                    textStatus + "\n" +
                    msg
                );
            }

        });

    });

}

let btnfoto = document.getElementById("btnfoto");
// Registra o evento quando a página carregar
if(btnfoto){
    fotoperfil();
}


function msgLink(){


    let msg = document.getElementById("msgPsi");


   if(msg.style.display == "none"){
        msg.style.display = 'block'; 

        /*setTimeout(()=>{
            msg.style.display = 'none'; 
        },6000)*/
    }    
   
}

function senhas(){


    const senha = document.getElementById("senha");
    const confirmar = document.getElementById("confSenha");
    let btn = document.getElementById("submitbtn");
    let msg = document.getElementsByClassName("msgsenha");
    senha.addEventListener("input", () => {

     if(senha.value !== confirmar.value ){

        
        
        btn.setAttribute("disabled","disabled");
        senha.classList.add("msgDeErro");

        for(var i = 0; i < msg.length; i++){

            msg[i].innerText = 'senhas não coincidem';
        }
        

    }});

    confirmar.addEventListener("input", () => {

     if(senha.value  !== confirmar.value ){

       
        btn.setAttribute("disabled","disabled");
        confirmar.classList.add("msgDeErro");

        for(var i = 0; i < msg.length; i++){

            msg[i].innerText = 'senhas não coincidem';
        }

    }});
    
    if(senha.value  == confirmar.value ){
        btn.removeAttribute("disabled");

        for(var i = 0; i < msg.length; i++){

            msg[i].innerText = '';
        }
    }
}
/*function senhas(){

    let form = document.getElementById("formNovoAluno");

    form.addEventListener("submit", (e) => {

    const senha = document.getElementById("senha").value;
    const confirmar = document.getElementById("confSenha").value;

    if (senha != confirmar) {

        // Impede o envio do formulário
        e.preventDefault();

        alert("As senhas não coincidem!");

    }

});
}*/

function pesquisaPsi(){
    const pesquisa = document.getElementById("pesquisaPsi");

    pesquisa.addEventListener("input", () => {

    let valorPesquisa = pesquisa.value.toLowerCase();

    let cards = document.querySelectorAll(".cardPsicologo");

    cards.forEach(card => {

        let nome = card
            .querySelector(".nomePsicologo")
            .innerText
            .toLowerCase();

        if(nome.includes(valorPesquisa)){

            card.style.display = "";

        }else{

            card.style.display = "none";

        }

    });

});
}


function consulta(){

        document
    .querySelectorAll(".btnConfirmar")
    .forEach(botao => {

    botao.addEventListener("click", function(){

        let idconsulta = this.value;

        $.ajax({

    url: "consulta.php",

    type: "post",

    data: {

        idConsulta: idconsulta

    },

    success: function(retorno){

        retorno=JSON.parse(retorno);
        if(retorno == "Confirmada"){
            location.reload();
        }

    }

});

    });

});
}


function cancelar(){

        document
    .querySelectorAll(".btnCancelar")
    .forEach(botao => {

    botao.addEventListener("click", function(){

        let idconsulta = this.value;

        $.ajax({

    url: "consulta.php",

    type: "post",

    data: {

        idCancelar: idconsulta

    },

    success: function(retorno){
        
        retorno=JSON.parse(retorno);
        location.reload();

    }

});

    });

});
}

function salvarLink(){

    document
    .querySelectorAll(".btnSalvarLink")
    .forEach(botao => {

        botao.addEventListener("click", function(){

            let idConsulta = this.value;

            let linkConsulta = document.querySelector(".inputLink").value;

            $.ajax({

                url: "salvarLink.php",

                type: "post",

                data: {

                    idConsulta: idConsulta,
                    link: linkConsulta

                },

                success: function(retorno){

                    retorno = JSON.parse(retorno);

                    if(retorno == "OK"){

                        location.reload();

                    }

                }

            });

        });

    });

}