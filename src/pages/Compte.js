export default class Compte {
    init() {
        console.log("init compte");

        const span = document.querySelector("span.file-name");
        const label = document.querySelector("label.video_file")

        document.querySelector("input.video_file").addEventListener("change", function (event) {
            const fileName = event.target.files.length > 0 ? event.target.files[0].name : "Aucun fichier sélectionné";
            span.textContent = fileName;
            span.classList.remove('hidden');
            label.style.color = ('rgba(0,0,0,0)');
        });

    }
}
