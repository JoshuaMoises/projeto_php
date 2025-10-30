<?php
interface Crud
{
    public function create($dados);
    public function read();
    public function update($dados);
    public function delete($id);
}