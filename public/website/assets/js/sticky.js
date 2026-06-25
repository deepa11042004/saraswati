// Create a clone of the menu, right next to original.
var clonedMenu = $('.wsmainfull').addClass('original').clone().insertAfter('.wsmainfull').addClass('cloned');
clonedMenu.find('.desktoplogo, .header-button').remove();
clonedMenu.css({
  'position': 'fixed',
  'top': 0,
  'margin-top': 0,
  'z-index': 9999,
  'box-sizing': 'border-box',
  'width': '100vw',
  'left': 0,
  'right': 0,
  'background-color': '#fff',
  'box-shadow': '0 2px 5px rgba(0,0,0,0.1)'
}).removeClass('original').hide();

function checkStickyForceMobile() {
  var $navItems = $('.wsmenu > .wsmenu-list > li');
  var $container = $('.wsmainwp');
  if (!$navItems.length || !$container.length) return;

  var navWidth = 0;
  $navItems.each(function () {
    navWidth += $(this).outerWidth(true);
  });

  var availableWidth = $container.innerWidth() - 180;
  if ($(window).outerWidth() <= 1199 || navWidth > availableWidth) {
    $('body').addClass('force-mobile');
  } else {
    $('body').removeClass('force-mobile');
  }
}

checkStickyForceMobile();
scrollIntervalID = setInterval(stickIt, 10);

function stickIt() {
  checkStickyForceMobile();

  var orgElementPos = $('.original').offset();
  if (!orgElementPos) return;

  var orgElementTop = orgElementPos.top;

  if ($(window).scrollTop() >= (orgElementTop + 5)) {
    $('.cloned').show();
    $('.original').css('opacity', '0');
  } else {
    $('.cloned').hide();
    $('.original').css('opacity', '1');
  }
}
