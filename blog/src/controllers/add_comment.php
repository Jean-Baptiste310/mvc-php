<?php
//src/controllers/add_comment.php
require_once('src/model/comment.php');
function addComment(string $post, array $input)
{
        $author =null;
        $comment =null;
        if(!empty($input['author'])&&!empty($input['comment'])){
            $author= $input['author'];
            $comment =$input['comment'];
        }else {
            throw new Exception('Les données du formulaire sont invalides.');
        }
        $success = createComment($post, $author,$comment);
        if(!$success){
            throw new Exception('Impossible dajouter lecommentaire !');
        }else{
            header('Location: index.php?action=post&id=' .$post);
        }
}