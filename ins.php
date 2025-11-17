<!-- データベース接続 -->
<?php require './dbconnect.php'; ?>

<!-- 関数 -->
<?php require './common.php' ?>

<!-- データベースから必要なデータを取得 -->
<?php
    // makerテーブルを取得
    $rows_maker = $db->prepare('SELECT * FROM maker ORDER BY code');
    $rows_maker->execute();

    // bunruiテーブルを取得
    $rows_bunrui = $db->prepare('SELECT * FROM bunrui ORDER BY code');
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
            <div class="mb-3">
                商品名：<br>
                <input type="text" name="name" id=name>
                <span class="text-danger"></span>
            </div>

            <div class="mb-3">
                売価：<br>
                <input type="text" name="baika" id="baika">
                <span class="text-danger"></span>
            </div>

            <div class="mb-3">
                仕入：<br>
                <input type="text" name="shiire" id="shiire">
                <span class="text-danger"></span>
            </div>

            <div class="mb-3">
                メーカー：<br>
                <select name="maker">
                    <?php
                        // makerテーブルを1行ずつ処理してプルダウンにする
                        foreach($rows_maker as $row) {
                            echo '<option value="' . $row['code'] . '">' . $row['name'] . '</option>';
                        }
                    ?>
                </select>
            </div>

            <div class="mb-3">
                商品分類：<br>
                <?php
                    $flg = true; //フラグ

                    // bunruiテーブルを1行ずつ処理してラジオボタンにする
                    foreach($rows_bunrui as $row) {
                        // 1行目のラジオボタンをチェック済み状態にする
                        if($flg) {
                            echo '<input type="radio" name="bunrui" value="' . $row['code'] . '" checked>';
                            $flg = false;
                        } else {
                            echo '<input type="radio" name="bunrui" value="' . $row['code'] . '">';
                        }
                        echo $row['name'];
                    }
                ?>
            </div>
            <!-- onclickでjavascript実行 inputの内容が未入力かどうかを判定 -->
            <button type="submit" name="action" value="ins" onclick="return check()">登録</button>
        </form>

        <a href="./index.php">戻る</a>
    </main>

    <script>
        // input要素の未入力チェック
        function check(){
            // それぞれのinput要素を取得（オブジェクト）
            let name = document.getElementById('name');
            let baika = document.getElementById('baika');
            let shiire = document.getElementById('shiire');

            // 兄弟要素のspanを取得
            let nameSib = name.nextElementSibling;
            let baikaSib = baika.nextElementSibling;
            let shiireSib = shiire.nextElementSibling;
            
            // すべて入力されていたらtrueを返して登録処理を行う
            if(name.value !== '' && baika.value !== '' && shiire.value !== '') {
                return true;
            } else {
                // 未入力時に入力を促す文言を出力
                if(name.value === '') {
                    // span要素のテキストのみ変更
                    nameSib.textContent = '商品名が未入力です';
                } else {
                    // 入力されてた場合は未入力時の文言を消す
                    nameSib.textContent = '';
                }
                
                if(baika.value === '') {
                    baikaSib.textContent = '売価金額が未入力です';
                } else {
                    baikaSib.textContent = '';
                }
                
                if(shiire.value === '') {
                    shiireSib.textContent = '仕入金額が未入力です';
                } else {
                    shiireSib.textContent = '';
                }

                // upd.phpに送信するのを防ぐ
                return false;
            }
            
        }
    </script>
</body>

</html>