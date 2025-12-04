<?php
use yii\helpers\Url;
?>
<script type="text/javascript">
<?php $this->beginBlock('JS_END') ?>
    yii.processUsers = (function ($) {
        var _onSearch = false;
        var pub = {
            UserSearch: function () {
                if (!_onSearch) {
                    _onSearch = true;
                    var $th = $(this);
                    setTimeout(function () {
                        _onSearch = false;
                        var data = {
                            name: <?= json_encode($name) ?>,
                            target: $th.data('target'),
                            term: $th.val(),
                            <?= Yii::$app->request->csrfParam ?>: <?= json_encode(Yii::$app->request->csrfToken) ?>
                        };
                        var target = '#' + $th.data('target');
                        $.get('<?= Url::toRoute(['user-search']) ?>', data, function (html) {
                            $(target).html(html);
                        });
                    }, 500);
                }
            },
            action: function () {
                var action = $(this).data('action');
                var params = $((action == 'assign' ? '#available' : '#assigned') + ', .user-search').serialize();
                params += '&<?= Yii::$app->request->csrfParam ?>=' + encodeURIComponent(<?= json_encode(Yii::$app->request->csrfToken) ?>);
                var urlAssign = '<?= Url::toRoute(['assign-users', 'name' => $name, 'action' => 'assign']) ?>';
                var urlDelete = '<?= Url::toRoute(['assign-users', 'name' => $name, 'action' => 'delete']) ?>';
                $.post(action == 'assign' ? urlAssign : urlDelete, params, function (r) {
                    $('#available').html(r[0]);
                    $('#assigned').html(r[1]);
                    if (r[2].length > 0) {
                        alert('Errors occurred: ' + r[2].join(', '));
                    }
                });
                return false;
            }
        }
        return pub;
    })(window.jQuery);
<?php $this->endBlock(); ?>

<?php $this->beginBlock('JS_READY') ?>
    $('.user-search').keydown(yii.processUsers.UserSearch);
    $('a[data-action]').click(yii.processUsers.action);
<?php $this->endBlock(); ?>
</script>
<?php
yii\web\YiiAsset::register($this);
$this->registerJs($this->blocks['JS_END'], yii\web\View::POS_END);
$this->registerJs($this->blocks['JS_READY'], yii\web\View::POS_READY);
?>