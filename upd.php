<!-- データベース接続 -->
<?php require './dbconnect.php'; ?>

<!-- 関数 -->
<?php require './common.php' ?>

<!-- 処理 -->
<?php
    try {
            // h()=htmlspecialchars
            $code = (int)$_POST['code'];  //商品コード
            $name = h($_POST['name']);  //商品名
            $baika = h((int)str_replace(',', '', $_POST['baika']));  //売価
            $shiire = h((int)str_replace(',', '', $_POST['shiire']));  //仕入
            $maker = (int)$_POST['maker'];  //メーカーコード
            $bunrui = (int)$_POST['bunrui'];  //分類コード
            $upd_date = date('Y-m-d H:i:s');  //更新日


            // 更新ボタンが押されたら処理
            if($_POST['action'] === 'upd') {
                $rows = $db->prepare('UPDATE shohin set name=?, baika=?, shiire=?, maker=?, bunrui=?, upd_date=? WHERE code=?');
                $rows->bindParam(1, $name, PDO::PARAM_STR);
                $rows->bindParam(2, $baika, PDO::PARAM_INT);
                $rows->bindParam(3, $shiire, PDO::PARAM_INT);
                $rows->bindParam(4, $maker, PDO::PARAM_INT);
                $rows->bindParam(5, $bunrui, PDO::PARAM_INT);
                $rows->bindParam(6, $upd_date , PDO::PARAM_STR);
                $rows->bindParam(7, $code, PDO::PARAM_INT);
                $rows->execute();
            }

            // 削除ボタンが押されたら処理
            if($_POST['action'] === 'delete') {
                $rows = $db->prepare('DELETE FROM shohin WHERE code=?');
                $rows->bindParam(1, $code, PDO::PARAM_INT);
                $rows->execute();
            }

            // 登録ボタンが押されたら処理
            if($_POST['action'] === 'ins') {
                // 登録日と更新日を変数に格納
                $ins_date = date('Y-m-d H:i:s');
                $upd_date = date('0-0-0 0:0:0');

                // 登録処理
                $rows = $db->prepare('INSERT INTO shohin(name, baika, shiire, maker, bunrui, ins_date, upd_date) VALUES(?, ?, ?, ?, ?, ?, ?)');
                $rows->bindParam(1, $name, PDO::PARAM_STR);
                $rows->bindParam(2, $baika, PDO::PARAM_INT);
                $rows->bindParam(3, $shiire, PDO::PARAM_INT);
                $rows->bindParam(4, $maker, PDO::PARAM_INT);
                $rows->bindParam(5, $bunrui, PDO::PARAM_INT);
                $rows->bindParam(6, $ins_date , PDO::PARAM_STR);
                $rows->bindParam(7, $upd_date , PDO::PARAM_STR);
                $rows->execute();
            }

            // リダイレクト
            header('Location: ./index.php');

        } catch(PDOException $e) {
            echo '例外エラー' . $e->getMessage();
        }
?>