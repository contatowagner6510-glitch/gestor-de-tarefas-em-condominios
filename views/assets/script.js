// ACCORDION -- funcionamento dos botões de abrir e fechar o formulário de cadastro de tarefas
const accordionBtn = document.getElementById("button");
const panel = accordionBtn.nextElementSibling;

const voltarBtn = panel.querySelector(".btn-primary");


accordionBtn.addEventListener("click", function() {
  this.classList.toggle("active");
  panel.style.display = (panel.style.display === "block") ? "none" : "block";
});


voltarBtn.addEventListener("click", function() {
  panel.style.display = "none";        
  accordionBtn.classList.remove("active"); 
});
