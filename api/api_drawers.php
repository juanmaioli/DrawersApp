<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=utf-8");
mb_internal_encoding('UTF-8');
mb_http_output('UTF-8');
$usr_timezone = -3;
include("../config.php");
$conn = new mysqli($db_server, $db_user, $db_pass, $db_name, $db_serverport);
mysqli_set_charset($conn, 'utf8');

$tipoSql = $_GET['id'] ?? '';
$parametro = explode("-", $tipoSql);
$tarea = $parametro[0] ?? '';
$p1 = $parametro[1] ?? '';
$p2 = $parametro[2] ?? '';

$sql = "";
$types = "";
$params = [];

switch ($tarea) {
    case 'list':
        $ownerId = (int) $p1;
        $catId = (int) $p2;
        if ($catId === 0) {
            $whereClause = " WHERE drawer_owner = ? AND drawer_delete = 0 ";
            $types = "i";
            $params = [$ownerId];
        } else {
            $whereClause = " WHERE drawer_owner = ? AND drawer_delete = 0 AND drawer_category = ? ";
            $types = "ii";
            $params = [$ownerId, $catId];
        }
        $sql = "SELECT
      drawers_category.category_name,
      drawers_category.category_color,
      drawers_drawer.drawer_id,
      drawers_drawer.drawer_name,
      drawers_drawer.drawer_owner,
      drawers_drawer.drawer_delete,
      drawers_drawer.drawer_location,
      drawers_drawer.drawer_image,
      drawers_drawer.drawer_descriptinon,
      (SELECT GROUP_CONCAT( item_name SEPARATOR ',' ) FROM drawers_items WHERE item_drawer = drawers_drawer.drawer_id ) AS items_included,
      (SELECT sum(item_amount) as total FROM drawers_items WHERE item_drawer = drawers_drawer.drawer_id GROUP BY item_drawer) AS items_total,
      (SELECT sum(total_price) as total_price FROM total_price_drawer WHERE drawer = drawers_drawer.drawer_id) AS drawer_price
      FROM drawers_drawer
      LEFT JOIN drawers_category ON drawers_drawer.drawer_category = drawers_category.category_id
      $whereClause
      ORDER BY drawer_name";
        break;
    case 'view':
        $types = "i";
        $params = [(int) $p1];
        $sql = "SELECT
      drawers_drawer.drawer_id,
      drawers_drawer.drawer_name,
      drawers_drawer.drawer_category,
      drawers_drawer.drawer_owner,
      drawers_drawer.drawer_location,
      drawers_drawer.drawer_descriptinon,
      drawers_drawer.drawer_image,
      drawers_drawer.drawer_image_full,
      drawers_drawer.drawer_date,
      drawers_drawer.drawer_update,
      drawers_drawer.drawer_delete,
      drawers_category.category_name,
      drawers_category.category_color
    FROM drawers_drawer
    INNER JOIN drawers_category ON drawers_drawer.drawer_category = drawers_category.category_id
    WHERE drawer_id = ?";
        break;
    case 'categorylist':
        $sql = "SELECT
      drawers_category.category_id,
      drawers_category.category_name,
      drawers_category.category_color,
      ( SELECT sum( item_amount ) AS total FROM drawers_items WHERE item_category = drawers_category.category_id ) AS ItemsPerCategory,
      ( SELECT count(*) AS total FROM drawers_drawer WHERE drawer_category = drawers_category.category_id GROUP BY drawer_category ) AS DrawersPerCategory,
      ( SELECT sum( total_price ) FROM total_price WHERE category = drawers_category.category_id GROUP BY category  ) AS DrawersPrice
    FROM drawers_category ORDER BY category_name";
        break;
    case 'categoryview':
        $types = "i";
        $params = [(int) $p1];
        $sql = "SELECT category_id, category_name, category_color FROM drawers_category WHERE category_id = ?";
        break;
    case 'itemview':
        $types = "i";
        $params = [(int) $p1];
        $sql = "SELECT
        drawers_items.item_id,
        drawers_items.item_drawer,
        drawers_items.item_name,
        drawers_items.item_amount,
        drawers_items.item_price,
        drawers_items.item_descrption,
        drawers_items.item_image,
        drawers_items.item_owner,
        drawers_items.item_category,
        drawers_items.item_brand,
        drawers_items.item_model,
        drawers_category.category_name,
        drawers_category.category_color,
        drawers_drawer.drawer_name
      FROM drawers_items
      INNER JOIN drawers_category ON drawers_items.item_category = drawers_category.category_id
      INNER JOIN drawers_drawer ON drawers_items.item_drawer = drawers_drawer.drawer_id
      WHERE item_id = ?";
        break;
    case 'itemlist':
        $types = "ii";
        $params = [(int) $p1, (int) $p2];
        $sql = "SELECT
          drawers_category.category_name,
          drawers_category.category_color,
          drawers_items.item_id,
          drawers_items.item_drawer,
          drawers_items.item_name,
          drawers_items.item_image,
          drawers_items.item_amount,
          drawers_items.item_price,
          drawers_items.item_descrption,
          drawers_items.item_category,
          drawers_items.item_owner,
          drawers_items.item_update,
          drawers_items.item_date
        FROM drawers_items
        INNER JOIN drawers_category ON drawers_items.item_category = drawers_category.category_id
        WHERE item_drawer = ? AND item_owner = ? AND item_delete = 0
        ORDER BY item_name ASC";
        break;
    case 'itemsall':
        $ownerId = (int) $p1;
        $catId = (int) $p2;
        if ($catId === 0) {
            $whereClause = " WHERE item_owner = ? AND item_delete = 0";
            $types = "i";
            $params = [$ownerId];
        } else {
            $whereClause = " WHERE item_owner = ? AND item_delete = 0 AND item_category = ? ";
            $types = "ii";
            $params = [$ownerId, $catId];
        }
        $sql = "SELECT
        drawers_category.category_name,
        drawers_category.category_color,
        drawers_items.item_id,
        drawers_items.item_drawer,
        drawers_items.item_name,
        drawers_items.item_image,
        drawers_items.item_amount,
        drawers_items.item_price,
        drawers_items.item_descrption,
        drawers_items.item_brand,
        drawers_items.item_model,
        drawers_items.item_category,
        drawers_items.item_owner,
        drawers_items.item_update,
        drawers_items.item_date,
        drawers_drawer.drawer_name,
        drawers_brand.brand_name
      FROM drawers_items
      INNER JOIN drawers_category ON drawers_items.item_category = drawers_category.category_id
      INNER JOIN drawers_drawer ON drawers_items.item_drawer = drawers_drawer.drawer_id
      INNER JOIN drawers_brand ON drawers_items.item_brand = drawers_brand.brand_id
      $whereClause
      ORDER BY item_name ASC";
        break;
    case 'totalprice':
        $sql = "SELECT sum(total_price) as total FROM total_price";
        break;
    case 'categoryprice':
        $limit = max(1, min(100, (int) $p1));
        $sql = "SELECT drawers_category.category_name AS Categoria, drawers_category.category_id AS ID, ( SELECT sum( total_price ) FROM total_price WHERE category = drawers_category.category_id GROUP BY category ) AS category_price FROM drawers_items INNER JOIN drawers_category ON drawers_items.item_category = drawers_category.category_id GROUP BY item_category ORDER BY category_price DESC LIMIT $limit";
        break;
    case 'categorytotal':
        $limit = max(1, min(100, (int) $p1));
        $sql = "SELECT drawers_category.category_name as Categoria, drawers_category.category_id AS ID, sum(item_amount) AS Total FROM drawers_items INNER JOIN drawers_category ON drawers_items.item_category = drawers_category.category_id GROUP BY item_category ORDER BY total DESC LIMIT $limit";
        break;
    case 'bookmarks':
        $sql = "SELECT * FROM drawers_fav WHERE fav_delete = 0 ORDER BY fav_title";
        break;
    case 'bookmarksdel':
        $sql = "SELECT * FROM drawers_fav ORDER BY fav_title";
        break;
    case 'deleteBookmark':
        $stmt = $conn->prepare("UPDATE drawers_fav SET fav_delete = 1 WHERE fav_mla = ?");
        $stmt->bind_param("s", $p1);
        $stmt->execute();
        $stmt->close();
        $sql = "";
        break;
    case 'restoreBookmark':
        $stmt = $conn->prepare("UPDATE drawers_fav SET fav_delete = 0 WHERE fav_mla = ?");
        $stmt->bind_param("s", $p1);
        $stmt->execute();
        $stmt->close();
        $sql = "";
        break;
    case 'clearBookmark':
        session_start();
        if (!empty($_SESSION['loggedin'])) {
            $conn->query("TRUNCATE TABLE drawers_fav");
        }
        $sql = "";
        break;
    case 'brandlist':
        $sql = "SELECT * FROM drawers_brand ORDER BY brand_name";
        break;
    default:
        $sql = "";
}

if (strlen($sql) > 5) {
    if ($types !== "") {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $result = $conn->query($sql);
    }

    $rawdata = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $rawdata[] = $row;
        }
    }
    if (isset($stmt)) {
        $stmt->close();
    }
    echo json_encode($rawdata, JSON_UNESCAPED_UNICODE);
}

$conn->close();
?>