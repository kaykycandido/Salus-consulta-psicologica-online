/*/ VARIÁVEL DE ESTADO GLOBAL:
// Esta variável DEVE ser declarada FORA da função para manter o valor
let slideIndex = 0;

function avancar() {
    // 1. Pega os elementos (isso pode ficar aqui ou fora, mas aqui garante que a lista está atualizada)
    const car = document.getElementById("topics");
    const carrossel = car.querySelectorAll("section");

    // 2. Remove a classe 'active' de todos (lógica de reset)
    carrossel.forEach(carrossel => {
        carrossel.classList.remove('active');
    });

    // 3. Incrementa o índice
    slideIndex++;

    // 4. Se o índice for maior ou igual ao número total de slides, volta para o início (0)
    // O '.length' te dá o tamanho da NodeList
    if (slideIndex >= carrossel.length) {
        slideIndex = 0; // Volta ao primeiro slide
    }

    // 5. Adiciona a classe 'active' ao novo slide
    carrossel[slideIndex].classList.add('active');
    
    // (A classe 'active' precisa ter CSS que exibe o slide)}*/

function tpUser() {
   var b =  document.getElementById("tpUser");
   var btn = document.getElementById("logUsuario");

   btn.addEventListener("click", () =>{

        if(b.style.display == 'none'){
            b.style.display = 'block'
        }
        else{
            b.style.display = 'none';
        }
            
        b.addEventListener("blur", ()=>{
                setTimeout(()=>{
                    
                },3000);
            })
            
        
    });
}

function direcao(pagina){
    window.location.href = pagina;
}
/*//////////////////////////////////////////////////////////////////////*/
function formatacao(){
    $('#fonePsi').mask('(00) 0 0000-0000');
    $('#crpPsi').mask('00/00000');
}

function dadosEnviados(){

    var btn= document.getElementById("msgPsi");
    var msg = document.getElementById("Contato");
    var formOrigem = msg.innerHTML;

    btn.addEventListener("click", () =>{
        msg.innerHTML = "<div style='text-align: center;'><h2>Envio concluído,</h2><h2>Aguarde nosso contato!</h2><br><img src='img/comente.png' style='width: 100px; height: auto; display: block; margin: 0 auto';></div>"; // Estilos para a imagem
        
    });

    setTimeout(()=>{
        msg.innerHTML = formOrigem;
    }, 10000)
}

    function cadastroPsi(){

            let nome = document.getElementById("nomePsi").value;
            let email = document.getElementById("emailPsi").value;
            let fone = document.getElementById("fonePsi").value;
            let crp = document.getElementById("crpPsi").value;
            let status = document.getElementById("statPsi").value;

            $.ajax({
            url  : 'psicoSalus.php', // destino de envio
            type : 'post', //metódo

            //Envio
            data : {

                //variavel que receberá no php :  variavel do js
                namePsi : nome,
                emailPsi: email,
                fonePsi: fone,
                crpPsi: crp,
                stts: status},

                //tipo
            datatype: 'json',

            success: function(retorno)// parâmetro - dado que será retornado
            {   
               
                if(retorno){

                    retorno = JSON.parse(retorno);

                    var msg = document.getElementById("Contato");
                    var formOrigem = msg.innerHTML;

                    msg.innerHTML = "<div><img src='img/comente.png' style='width: 100px; height: auto; display: block; margin: 0 auto';><br><h2>"+retorno+"</h2></div>"; // Estilos para a imagem

                    setTimeout(()=>{
                        msg.innerHTML = formOrigem;
                    }, 15000)
                }
            },
                
            error: function(cod, textStatus, msg) // caso não seja executado, procurará este item e retornará sempre 3 variaveis 
            {
                alert("Houve um erro na comunicação com o servidor \n"+cod+"\n"+textStatus+"\n"+msg);
            }		
    });
}
