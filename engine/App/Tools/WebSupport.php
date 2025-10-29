<?php

/* Ir migrando para trait e PSR-4 com uso de name spaces
 * os proximos metodos deve ser implementados aqui dentro*/

namespace App\Tools;

trait WebSupport
{

    private $meta = array();

    /**
     * @param $name_meta = string;
     * @param $value = string;
     */
    public function addMeta($name_meta, $value)
    {
        $this->meta[0][$name_meta] = $value;
    }

    /**
     * Set all patner for matatags
     * @return void
     */
    public function setMetaDefault()
    {

        $this->addMeta('title', "Sistema Sequence, sistema de gestão parceiro de sua empresa. ");
        $this->addMeta('description', "Sistema de gerenciamento de lojas virtuais, marketplaces, web sites institucionais e muito mais.");
        $this->addMeta('keywords', "Gestão, CMS, Lojas Virtuais, Marketplaces, Newsletters");
        $this->addMeta('author', "Goon Design and Technology");
        $this->addMeta('url', current_url());
        $this->addMeta('site_name', "Sequence Web");
        $this->addMeta('imgs', array(array("src" => asset('img/opengraph.png'))));

    }

    /**
     * Set all patner for matatags
     * @return void
     */
    public function addImgsMeta($src)
    {
        $this->meta[0]['imgs'] = [];
        $this->meta[0]['imgs'][] = array('src' => $src);

    }

    /**
     * @return array
     */
    public function getMeta()
    {

        return $this->meta;

    }

}
