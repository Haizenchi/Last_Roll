<?php
namespace App\Repository;

use App\Database\Mysql;

class TagRepository
{
    private \PDO $connect;

    public function __construct()
    {
        $this->connect = (new Mysql())->connectBDD();
    }

    public function findByCategory(string $category): array
    {
        $sql = 'SELECT id_tag, tag_name FROM `tag` WHERE tag_category = :tag_category';
        $request = $this->connect->prepare($sql);
        $request->bindValue(':tag_category', $category);
        $request->execute();

        return $request->fetchAll(\PDO::FETCH_ASSOC);
    }
}
