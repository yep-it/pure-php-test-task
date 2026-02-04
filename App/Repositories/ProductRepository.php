<?php
namespace App\Repositories;

class ProductRepository extends Repository
{

    public function getData(): array
    {
        $sql = "
            SELECT 
                g.name as product_name, 
                af1.name as field1_name, 
                afv1.name as field1_value,
                af2.name as field2_name, 
                afv2.name as field2_value
            FROM goods g
            LEFT JOIN additional_goods_field_values agfv1 ON g.id = agfv1.good_id AND agfv1.additional_field_id = 1
            LEFT JOIN additional_fields af1 ON agfv1.additional_field_id = af1.id
            LEFT JOIN additional_field_values afv1 ON agfv1.additional_field_value_id = afv1.id
            LEFT JOIN additional_goods_field_values agfv2 ON g.id = agfv2.good_id AND agfv2.additional_field_id = 2
            LEFT JOIN additional_fields af2 ON agfv2.additional_field_id = af2.id
            LEFT JOIN additional_field_values afv2 ON agfv2.additional_field_value_id = afv2.id
        ";

        return $this->pdo->query($sql)->fetchAll();
    }
}
