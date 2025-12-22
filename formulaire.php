<?php 
$inputs = [
    [
        "name" => "firstName",
        "placeholder" => "type uoure first name",
        "required" => false,
        "type" => "text"
    ],
    [
        "name" => "lastName",
        "placeholder" => "type your last name",
        "required" => false,
        "type" => "text"
    ],
    [
        "name" => "email",
        "placeholder" => "type your email",
        "required" => false,
        "type" => "email"
    ],
    [
        "name" => "phon",
        "placeholder" => "type your phone number",
        "required" => false,
        "type" => "text"
    ],
    [
        "name" => "adress",
        "placeholder" => "type your adress",
        "required" => false,
        "type" => "text"
    ]
    
];


function form($input , $method , $action){  
    return ' <form method="'.$method.'" action="'.$action.'" >'
                .form_group(input: $input).'
                <input name="ajouter" type="submit" class="btn btn-primary">
            </form>' ;
}



function form_group($input){
    $groups ='';
    foreach($input as $inputKey => $inputValue){
        $groups .= '<div class="mb-3">' .form_label($inputValue['name']) .form_input($inputValue) . '</div>' ;
    }
   return $groups ;
}

function form_label($nom){
    return '
            <label for="'.$nom.'" class="form-label">'.$nom.'</label>
    ';
}

function form_input($input){
    return '
    <input type="'.$input['type'].'" name="'.$input['name'].'" placeholder="'.$input['placeholder'].'" class="form-control" id="'.$input['name'].'"   aria-describedby="emailHelp"  '.required($input['required']).'>
    ';
}


function required($required){
    if($required){
        return 'required';
    }

    return '' ;
}

?>

