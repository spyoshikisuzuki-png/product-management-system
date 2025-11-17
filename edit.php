<!-- データベース接続 -->
<?php require './dbconnect.php'; ?>

<!-- 関数 -->
<?php require './common.php' ?>

<!-- データベースから必要なデータを取得 -->
<?php
    // index.phpから編集したい行(aタグ)を選びcodeをURLで取得
    $code = (int)$_REQUEST['code'];

    // 取得したcodeのshohinテーブルの行を取得
    $rows_shohin = $db->prepare('SELECT * FROM shohin WHERE code=?');
    $rows_shohin->bindParam(1, $code, PDO::PARAM_INT);
    $rows_shohin->execute();
    $row_shohin = $rows_shohin->fetch();

    // makerテーブルを取得
    $rows_maker = $db->prepare('SELECT * FROM maker');
    $rows_maker->execute();

    // bunruiテーブルを取得
    $rows_bunrui = $db->prepare('SELECT * FROM bunrui');
    $rows_bunrui->execute();

?>
<!doctype html>
<html lang="ja">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/style.css">

    <title>データベース課題</title>

</head>

<body>
    <header>
        <h1 class="font-weight-normal">データ編集画面</h1>
    </header>

    <main>
        <h2>データ一覧</h2>

        <!-- 編集フォーム -->
        <form action="./upd.php" method="post" class="mb-5">
            <!-- h()=htmlspecialchars -->
            <!-- 商品コードをhiddenで取得 -->
            <input type="hidden" name="code" value="<?php echo $row_shohin['code']; ?>">
            <div class="mb-3">
                商品名：<br>
                <input type="text" name="name" value="<?php echo h($row_shohin['name']); ?>">
            </div>

            <div class="mb-3">
                売価：<br>
                <input type="text" name="baika" value="<?php echo h(number_format($row_shohin['baika'])); ?>">
            </div>

            <div class="mb-3">
                仕入：<br>
                <input type="text" name="shiire" value="<?php echo h(number_format($row_shohin['shiire'])); ?>">
            </div>

            <div class="mb-3">
                メーカー：<br>
                <select name="maker">
                    <?php
                        // makerテーブルを1行ずつ処理してプルダウンにする
                        foreach($rows_maker as $row) {
                            // index.phpで選択したmakerコードとmakerテーブルのcodeを1行ずつ比較する
                            if($row_shohin['maker'] === $row['code']) {
                                // index.phpで選択されたmaker名を表示
                                echo '<option value="' . $row['code'] . '" selected>' . $row['name'] . '</option>';
                            } else {
                                echo '<option value="' . $row['code'] . '">' . $row['name'] . '</option>';
                            }
                        }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                商品分類：<br>
                <?php
                    // bunruiテーブルを1行ずつ処理してラジオボタンにする
                    foreach($rows_bunrui as $row) {
                        // index.phpで選択したbunruiコードとbunruiテーブルのcodeを1行ずつ比較する
                        if($row_shohin['bunrui'] === $row['code']) {
                            // index.phpで選択されたbunruiをチェックして表示
                            echo '<input type="radio" name="bunrui" value="' . $row['code'] . '" checked>';
                        } else {
                            echo '<input type="radio" name="bunrui" value="' . $row['code'] . '">';
                        }
                        echo $row['name'];
                    }
                ?>
            </div>

            <button type="submit" name="action" value="upd">更新</button>
            <button type="submit" name="action" value="delete">削除</button>
        </form>

        <a href="./index.php">戻る</a>
    </main>


</body>

</html>