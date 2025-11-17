<!-- データベース接続 -->
<?php require './dbconnect.php'; ?>

<!-- 関数 -->
<?php require './common.php' ?>

<!-- データベースから必要なデータを取得 -->
<?php
    // shohin,maker,bunruiテーブルを結合して取得
    $rows = $db->prepare('SELECT * FROM shohin s LEFT JOIN maker m ON s.maker=m.code LEFT JOIN bunrui b ON s.bunrui=b.code;' );
    $rows->execute();
    // データを全て変数に配列として格納
    $rowsAll = $rows->fetchAll();

    // makerテーブルを取得
    $rows_maker = $db->prepare('SELECT * FROM maker');
    $rows_maker->execute();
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

    <!-- JQuery UI -->
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>

    <!-- カレンダーを日本語対応 -->
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1/i18n/jquery.ui.datepicker-ja.min.js"></script>

    <!-- JQuery UIでカレンダー作成 -->
    <script>
      $(function() {
        $('#datepicker').datepicker({
          dateFormat: "yy-mm-dd"
        });
      });
    </script>

</head>

<body>
    <header>
        <h1 class="font-weight-normal">データベース課題</h1>
    </header>

    <main>
        <h2 class="mb-5">データ一覧</h2>

        <!-- 登録ボタンins.phpにジャンプ -->
        <!-- aタグでも良い -->
        <form action="./ins.php" method="post">
            <button type="submit" formaction="./ins.php">データ登録</button>
        </form>

        <form action="./index.php" method="post" class="mb-5" autocomplete="off">
            <input id="datepicker" class="mb-3" type="text" name="date"><br>
            <select name="maker">
                <!-- 初期セレクト -->
                <option selected></option>
                <?php
                    // makerテーブルの内容を1行ずつ取り出す
                    while($row_maker = $rows_maker->fetch()) {
                        echo '<option value="' . $row_maker['code'] . '">' . $row_maker['name'] . '</option>';
                    }
                ?>
            </select>
            <button type="submit" name="action" value="search">検索</button>
            <button type="submit">リセット</button>
        </form>
        
        <?php
            // 出力をフラグによって変える（該当データがない場合にfalse）
            $flg = true;


            // 検索が押されたら件数と出力内容を取得する
            if($_POST['action'] === 'search') {
                // h()=htmlspecialchars
                $date = h($_POST['date']);  //検索日付
                $date_processing = date('Y-m-d 23:59:59', strtotime($date)); //DBで該当日付取得用
                $maker = $_POST['maker'];  //検索メーカー
                
                // 検索日付に該当するデータを取得
                $rows_searchDate = $db->prepare('SELECT * FROM shohin s LEFT JOIN maker m ON s.maker=m.code LEFT JOIN bunrui b ON s.bunrui=b.code WHERE s.ins_date>=? AND s.ins_date<=?');
                $rows_searchDate->bindParam(1, $date);
                $rows_searchDate->bindParam(2, $date_processing);
                $rows_searchDate->execute();
                // データを全て変数に配列として格納
                $rowsAll_searchDate = $rows_searchDate->fetchAll();

                // 検索メーカーに該当するデータを取得
                $rows_searchMaker = $db->prepare('SELECT * FROM shohin s LEFT JOIN maker m ON s.maker=m.code LEFT JOIN bunrui b ON s.bunrui=b.code WHERE s.maker=?');
                $rows_searchMaker->bindParam(1, $maker);
                $rows_searchMaker->execute();
                // データを全て変数に配列として格納
                $rowsAll_srarchMaker = $rows_searchMaker->fetchAll();

                // 件数を変数に格納
                $count_date = count($rowsAll_searchDate);
                $count_maker = count($rowsAll_srarchMaker);

                // 検索メーカー、検索日付のどちらかに該当データがあればtrue　なければfalse
                if($count_date !== 0 || $count_maker !== 0) {
                    // 両方データが入っている時（該当メーカーの件数を出力）
                    if($_POST['date'] !== '' && $_POST['maker'] !== '') {
                        $rowsAll = $rowsAll_srarchMaker;   //検索結果に該当するデータ配列に更新

                        echo '<p>' . $count_maker .'件該当しました</p>';
                    } else {
                        // 日付は入力されているがメーカーが入力されていない時（該当日付の件数を出力）
                        if($_POST['date'] !== '' && $_POST['maker'] === '') {
                            $rowsAll = $rowsAll_searchDate;  //検索結果に該当するデータ配列に更新

                            echo '<p>' . $count_date .'件該当しました</p>';
                        } else {
                            // メーカーは入力されているが日付が入力されていない時（該当メーカーの件数を出力）
                            if($_POST['date'] === '' && $_POST['maker'] !== '') {
                                $rowsAll = $rowsAll_srarchMaker;   //検索結果に該当するデータ配列に更新

                                echo '<p>' . $count_maker .'件該当しました</p>';
                            }
                        }
                    }
                } else {
                    $flg = false;  //該当がない場合に出力を変えるためのフラグ

                    echo '<p class="text-danger">該当データはありません。</p>';
                }
                echo '<hr>';
            }

            // データ出力
            foreach($rowsAll as $row) {
                $code = $row[0];    //商品コード
                $name = $row[1];    //商品名
                $baika = $row[2];   //売価
                $shiire = $row[3];  //仕入
                $maker_code = $row[4];  //メーカーコード
                $meker_name = $row[9];  //メーカー名
                $bunrui_code = $row[5];  //分類コード
                $bunrui_name = $row[11];  //分類名
                $ins_date = $row[6];  //登録日
                $upd_date = $row[7];  //更新日

                // キー、商品名、売価、仕入、メーカーコード、メーカー名、分類コード、分類名、登録日、更新日を"-"で結合
                $output = sprintf('%03d', $code) . '-' . $name . '-' . number_format($baika) . '-' . number_format($shiire) . '-' . sprintf('%03d', $maker_code) . '-' . $meker_name . '-' . $bunrui_code . '-' . $bunrui_name . '-' . $ins_date . '-' . $upd_date;

                if($flg) {
                    echo '<a href="./edit.php?code=' . $code . '">' . $output . '</a>';
                    echo '<hr>';
                }
            }
        ?>
    </main>
</body>

</html>