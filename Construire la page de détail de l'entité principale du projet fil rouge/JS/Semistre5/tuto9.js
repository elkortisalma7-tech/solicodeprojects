function calculerSomme(notes) {
    let somme = 0;
    for (let i = 0; i < notes.length; i++) {
        somme += notes[i];
    }
    return somme ;
}


let groupeA = [12, 14, 16];
let groupeB = [10, 18, 11, 13];

console.log("somme  Groupe A : " + calculerSomme(groupeA));
console.log("somme Groupe B : " + calculerSomme(groupeB));

