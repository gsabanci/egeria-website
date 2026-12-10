/**
 * Sözleşme bağlantıları ve üst üste açılan modallar.
 * - Onay metnindeki bağlantı <label> içinde olduğu için tıklanınca onay kutusu da değişiyordu: engellenir.
 * - Bağlantı klavyeyle (Enter/Boşluk) de açılır.
 * - Demo penceresi gibi açık bir modalın üstünde açılan sözleşme öne gelir; kapatılınca alttaki modal kaydırılabilir kalır.
 */
(function ($) {
  if (!$) return;

  $(document).on('click', '.c-policy-link', function (e) {
    e.preventDefault();
  });

  $(document).on('keydown', '.c-policy-link', function (e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      $($(this).data('target')).modal('show');
    }
  });

  $(document).on('show.bs.modal', '.modal', function () {
    var open = $('.modal.show').not(this).length;
    if (!open) return;
    var z = 999999 + open * 10;
    $(this).css('z-index', z);
    setTimeout(function () {
      $('.modal-backdrop').last().css('z-index', z - 1);
    }, 0);
  });

  $(document).on('hidden.bs.modal', '.modal', function () {
    $(this).css('z-index', '');
    if ($('.modal.show').length) $('body').addClass('modal-open');
  });
})(window.jQuery);
