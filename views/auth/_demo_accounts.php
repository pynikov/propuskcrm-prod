<?php
$publicDemoAccounts=function_exists('demo_accounts') ? demo_accounts() : [];
if($publicDemoAccounts):
  $demoCompanies=[];
  foreach($publicDemoAccounts as $account) {
    if(($account['role']??'')==='global_admin' || ($account['role']??'')==='global' || ($account['key']??'')==='global')continue;
    $companyKey=(string)($account['company_key']??'company');
    $demoCompanies[$companyKey]=(string)($account['company']??'Демо-компания');
  }
  $firstDemoCompany=(string)(array_key_first($demoCompanies)??'');
?>
<section class="demo-accounts" aria-labelledby="demo-accounts-title">
  <h2 id="demo-accounts-title">Выберите кабинет</h2>
  <p>Вход в один клик. Права ролей настоящие, данные доступны только для просмотра.</p>
  <?php if(count($demoCompanies)>1): ?>
  <label class="field-label" for="demo-company-choice">Демо-компания</label>
  <select id="demo-company-choice" class="field-input demo-company-choice">
    <?php foreach($demoCompanies as $key=>$name): ?><option value="<?= h($key) ?>"><?= h($name) ?></option><?php endforeach; ?>
  </select>
  <?php endif; ?>
  <div class="demo-account-grid">
  <?php foreach($publicDemoAccounts as $account):
    $isGlobal=in_array($account['role']??'', ['global_admin','global'],true)||($account['key']??'')==='global';
    $companyKey=(string)($account['company_key']??'company');
  ?>
    <form method="post" action="/login" class="demo-account-form" data-demo-account="<?= h($account['key']??'') ?>" <?= !$isGlobal ? 'data-demo-company="'.h($companyKey).'"' : 'data-demo-global="true"' ?> <?= !$isGlobal&&$companyKey!==$firstDemoCompany ? 'hidden' : '' ?>>
      <?= csrf_field() ?>
      <input type="hidden" name="email" value="<?= h($account['email']??'') ?>">
      <input type="hidden" name="password" value="<?= h($account['password']??'') ?>">
      <button type="submit" class="demo-account-button">
        <strong><?= h($account['label']??'Демо-кабинет') ?></strong>
        <span><?= $isGlobal ? 'Управление платформой' : 'Только просмотр' ?></span>
      </button>
    </form>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
