const form = document.getElementById('contactForm');
const requiredIds = ['name', 'email', 'message', 'companyname', 'age'];

form?.addEventListener('submit', function (e) {
  // 1. 未入力チェック（1つでも空、またはスペースのみなら true）
  const hasEmpty = requiredIds.some((id) => {
    const el = document.getElementById(id);
    return (el?.value ?? '').trim() === '';
  });

  // 未入力がある場合：送信を中止してエラーアラートを表示
  if (hasEmpty) {
    e.preventDefault();
    alert('必須項目が未入力です。入力内容をご確認ください。');
    return; // ここで処理を終了（確認ダイアログは出さない）
  }

  // 2. すべて入力されている場合：各入力値を取得して確認メッセージを作成
  const name = document.getElementById('name')?.value.trim();
  const email = document.getElementById('email')?.value.trim();
  const companyname = document.getElementById('companyname')?.value.trim();
  const age = document.getElementById('age')?.value.trim();
  const message = document.getElementById('message')?.value.trim();

  const confirmText =
    `以下の内容で送信してもよろしいですか？\n\n` +
    `・お名前: ${name}\n` +
    `・メールアドレス: ${email}\n` +
    `・会社名: ${companyname}\n` +
    `・年齢: ${age}\n` +
    `・お問い合わせ内容:\n${message}`;

  // 3. 確認ダイアログを表示
  const isConfirmed = confirm(confirmText);

  if (!isConfirmed) {
    // 「キャンセル」が押された場合：送信を中止
    e.preventDefault();
  }
  // 「OK」が押された場合：e.preventDefault() が呼ばれないため、そのままフォームが送信される
});

const colorBtn = document.getElementById('colorBtn');
const footer = document.querySelector('footer');

// 切り替えたい色のリスト（お好みで変更・追加できます）
const bgColors = ['blue', 'red', 'yellow', 'grey'];
let colorIndex = 0;

colorBtn?.addEventListener('click', function () {
  if (footer) {
    footer.style.backgroundColor = bgColors[colorIndex];
    // 次の色の番号へ進める（最後まで行ったら 0 に戻る）
    colorIndex = (colorIndex + 1) % bgColors.length;
  }
});
