// Captura o evento de envio do formulário de contato
document.getElementById('form-contato').addEventListener('submit', function(e) {
  e.preventDefault(); // Previne o envio padrão do formulário
  alert('Mensagem enviada com sucesso!'); // Exibe mensagem de confirmação
});