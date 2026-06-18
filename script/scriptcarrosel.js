const pai=document.querySelectorAll('.topicos');
const btnprev = document.getElementById('prev');
const btnnext = document.getElementById('next');

let sec =0;

function passar(){
    pai.forEach(item => item.classList.remove('on'))
}

function show(){
    pai[currentSlide].classList.add('on')
}
function proximo(){

    passar()
    if(currentSlide == pai.length -1){
        currentSlide=0

    }
    else{
        currentSlide++
    }
    show()
}
function show(){
    pai[currentSlide].classList.add('on')
}
function anterior(){

    passar()
    if(currentSlide == 0){
        currentSlide= pai.length -1

    }
    else{
        currentSlide--
    }
    show()
}

btnnext.addEventListener('click', passar)
btnprev.addEventListener('click', anterior)