(() => {
  const body = document.body;

  // is-scrolled（既存）
  const onScrollBasic = () => {
    body.classList.toggle('is-scrolled', window.scrollY > 20);
  };
  window.addEventListener('scroll', onScrollBasic, { passive: true });
  onScrollBasic();

  // DC：①が上に抜けたら②を固定（下にあるだけでは固定しない）
  const msg = document.querySelector('#dc-message');
  const subnav = document.querySelector('.dc-subnav');
  const header = document.querySelector('.site-header');

  if (!msg || !subnav || !header) return;

  const onScrollDC = () => {
    const headerH = header.getBoundingClientRect().height;
    const msgRect = msg.getBoundingClientRect();

    // ①の下端が「ヘッダーの下端」より上に行ったら固定
    const shouldFix = msgRect.bottom <= headerH;
    body.classList.toggle('is-dc-subnav-fixed', shouldFix);
  };

  window.addEventListener('scroll', onScrollDC, { passive: true });
  window.addEventListener('resize', onScrollDC);
  onScrollDC();
})();
