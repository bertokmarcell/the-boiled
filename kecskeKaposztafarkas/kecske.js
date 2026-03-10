const KECSKE="kepek/kecske2.png";
const KAPOSZTA="kepek/kaposzta.png";
const FARKAS="kepek/farkas.png";
const balista=[KECSKE,KAPOSZTA,FARKAS];
const csonak=[];
const joblista=[];
let irany =true;
const balpart=document.querySelector("#bal p")
const jobpart=document.querySelector("#job p")
const csonakelem=document.querySelector("#csonak p")

function megjelenit(lista=[],szuloelem,hely="") {
    let htmlszov = "";

    for (let index = 0; index < lista.length; index++) {
        htmlszov += `<img src="${lista[index]}" alt="kecske"> id=${hely}_${index}`;
        let hely=event.target.id.split("_")[0]
        let i = event.target.id.split("_")[1]
        switch (hely){
            case "b":
                csonak.push(balista[index])
                balista.slice(i,1)
            case "cs":
                csonak.push(balista[index])
                balista.slice(i,1)
            case "j":
                csonak.push(balista[index])
                balista.slice(i,1)
        }
    }

    szuloelem.innerHTML = htmlszov;
}
megjelenit(balista,balpart,"b")
megjelenit(joblista,jobpart,"j")
megjelenit(KAPOSZTA,csonakelem,"cs")
function esemenykezelo() {
    const kepelem = document.querySelectorAll("img");

    for (let index = 0; index < kepelem.length; index++) {
        kepelem[index].addEventListener("click", function() {
            console.log(event.target.id);
        });
    }
}


