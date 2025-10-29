// ** masks
// https://igorescobar.github.io/jQuery-Mask-Plugin/js/examples.js

$('.format_date').mask('00/00/0000', {
  placeholder: '__/__/____',
});
$('.format_cpf').mask('000.000.000-00', {
  placeholder: '___.___.___-__',
});
$('.format_cnpj').mask('00.000.000/0000-00', {
  placeholder: '__.___.___/____-__',
});
$('.format_time').mask('00:00:00', {
  placeholder: '__:__:__',
});
$('.format_date_time').mask('00/00/0000 00:00:00');

$('.format_cep').mask('00000-000', {
  placeholder: '_____-__',
});
$('.format_phone').mask('(00)00000-0000', {
  placeholder: '(__)____-____',
});
// $('.format_phone_with_ddd').mask('(00) 0000-0000');
// $('.format_phone_us').mask('(000) 000-0000');
// $('.format_mixed').mask('AAA 000-S0S');
// $('.format_ip_address').mask('099.099.099.099');
$('.format_percent').mask('##0,00%', {
  reverse: true,
});
$('.format_money').mask('#.##0,00', {
  placeholder: 'R$ 0,00',
  reverse: true,
});
