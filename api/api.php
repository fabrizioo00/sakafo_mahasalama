<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'recipes':
        $jsonString = file_get_contents('../data/recipes.json');
        $recipes = json_decode($jsonString, true);
        
        // Handle optional filtering
        $age_group = isset($_GET['age_group']) ? $_GET['age_group'] : '';
        $max_cost = isset($_GET['max_cost']) ? intval($_GET['max_cost']) : 0;
        
        $filtered = array_filter($recipes, function($recipe) use ($age_group, $max_cost) {
            $pass = true;
            if ($age_group && $recipe['age_group'] !== $age_group) {
                $pass = false;
            }
            if ($max_cost > 0) {
                $cost_val = intval(preg_replace('/[^0-9]/', '', $recipe['cost']));
                if ($cost_val > $max_cost) {
                    $pass = false;
                }
            }
            return $pass;
        });
        
        echo json_encode(array_values($filtered));
        break;
        
    case 'recipe':
        $id = isset($_GET['id']) ? $_GET['id'] : '';
        $jsonString = file_get_contents('../data/recipes.json');
        $recipes = json_decode($jsonString, true);
        
        $found = null;
        foreach($recipes as $recipe) {
            if($recipe['id'] === $id) {
                $found = $recipe;
                break;
            }
        }
        
        echo json_encode($found);
        break;
        
    case 'articles':
        $jsonString = file_get_contents('../data/articles.json');
        echo $jsonString;
        break;
        
    default:
        echo json_encode(["status" => "error", "message" => "Invalid action"]);
}
?>
