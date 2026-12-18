<?php
/* Generador PDF pequeño para los reportes del proyecto. No requiere Composer. */
class PdfBasico {
    private $paginas=[];
    private $pagina=-1;
    private $imagenes=[];
    private $ancho=595.28;
    private $alto=841.89;

    public function nuevaPagina(){
        $this->paginas[]='';
        $this->pagina=count($this->paginas)-1;
    }

    public function texto($x,$y,$texto,$tamano=11,$negrita=false){
        if($this->pagina<0)$this->nuevaPagina();
        $fuente=$negrita?'F2':'F1';
        $texto=$this->prepararTexto($texto);
        $this->paginas[$this->pagina].="BT /$fuente $tamano Tf $x ".($this->alto-$y)." Td ($texto) Tj ET\n";
    }

    public function parrafo($x,$y,$ancho,$texto,$tamano=11,$interlineado=15,$negrita=false){
        $lineas=$this->partirLineas($texto,$ancho,$tamano);
        foreach($lineas as $linea){$this->texto($x,$y,$linea,$tamano,$negrita);$y+=$interlineado;}
        return $y;
    }

    public function linea($x1,$y1,$x2,$y2){
        $this->paginas[$this->pagina].="$x1 ".($this->alto-$y1)." m $x2 ".($this->alto-$y2)." l S\n";
    }

    public function imagen($ruta,$x,$y,$ancho,$alto){
        if(!is_file($ruta))return false;
        $datos=@getimagesize($ruta);if(!$datos)return false;
        $rutaJpg=$ruta;$temporal='';
        if($datos['mime']!=='image/jpeg'){
            if(!function_exists('imagecreatefromstring'))return false;
            $origen=@imagecreatefromstring(file_get_contents($ruta));if(!$origen)return false;
            $temporal=tempnam(sys_get_temp_dir(),'campania_');
            imagejpeg($origen,$temporal,88);imagedestroy($origen);$rutaJpg=$temporal;$datos=getimagesize($rutaJpg);
        }
        $nombre='I'.(count($this->imagenes)+1);
        $this->imagenes[$nombre]=['datos'=>file_get_contents($rutaJpg),'ancho'=>$datos[0],'alto'=>$datos[1]];
        if($temporal)@unlink($temporal);
        $abajo=$this->alto-$y-$alto;
        $this->paginas[$this->pagina].="q $ancho 0 0 $alto $x $abajo cm /$nombre Do Q\n";
        return true;
    }

    public function descargar($nombre){
        if(!$this->paginas)$this->nuevaPagina();
        $objetos=[];
        $objetos[1]='<< /Type /Catalog /Pages 2 0 R >>';
        $objetos[3]='<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
        $objetos[4]='<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
        $siguiente=5;$idsImagen=[];
        foreach($this->imagenes as $nombreImagen=>$imagen){
            $idsImagen[$nombreImagen]=$siguiente;
            $datos=$imagen['datos'];
            $objetos[$siguiente]="<< /Type /XObject /Subtype /Image /Width {$imagen['ancho']} /Height {$imagen['alto']} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ".strlen($datos)." >>\nstream\n".$datos."\nendstream";
            $siguiente++;
        }
        $idsPaginas=[];
        foreach($this->paginas as $contenido){
            $idPagina=$siguiente++;$idContenido=$siguiente++;$idsPaginas[]=$idPagina;
            $recursos='/Font << /F1 3 0 R /F2 4 0 R >>';
            if($idsImagen){$recursos.=' /XObject <<';foreach($idsImagen as $nom=>$id)$recursos.=" /$nom $id 0 R";$recursos.=' >>';}
            $objetos[$idPagina]="<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$this->ancho} {$this->alto}] /Resources << $recursos >> /Contents $idContenido 0 R >>";
            $objetos[$idContenido]="<< /Length ".strlen($contenido)." >>\nstream\n$contenido\nendstream";
        }
        $hijos='';foreach($idsPaginas as $id)$hijos.="$id 0 R ";
        $objetos[2]='<< /Type /Pages /Kids ['.$hijos.'] /Count '.count($idsPaginas).' >>';
        ksort($objetos);$pdf="%PDF-1.4\n";$offset=[0];
        foreach($objetos as $id=>$objeto){$offset[$id]=strlen($pdf);$pdf.="$id 0 obj\n$objeto\nendobj\n";}
        $inicioXref=strlen($pdf);$max=max(array_keys($objetos));$pdf.="xref\n0 ".($max+1)."\n0000000000 65535 f \n";
        for($i=1;$i<=$max;$i++)$pdf.=sprintf('%010d 00000 n ',isset($offset[$i])?$offset[$i]:0)."\n";
        $pdf.="trailer\n<< /Size ".($max+1)." /Root 1 0 R >>\nstartxref\n$inicioXref\n%%EOF";
        header('Content-Type: application/pdf');header('Content-Disposition: attachment; filename="'.$nombre.'"');header('Content-Length: '.strlen($pdf));echo $pdf;exit;
    }

    private function prepararTexto($texto){
        $texto=str_replace(['\\','(',')'],['\\\\','\\(','\\)'],(string)$texto);
        $convertido=@iconv('UTF-8','Windows-1252//TRANSLIT',$texto);
        return $convertido!==false?$convertido:$texto;
    }

    private function partirLineas($texto,$ancho,$tamano){
        $maximo=max(8,(int)floor($ancho/($tamano*0.52)));$palabras=preg_split('/\s+/u',trim((string)$texto));$lineas=[];$linea='';
        foreach($palabras as $palabra){$prueba=$linea===''?$palabra:$linea.' '.$palabra;if(mb_strlen($prueba)<=$maximo)$linea=$prueba;else{if($linea!=='')$lineas[]=$linea;$linea=$palabra;}}
        if($linea!==''||!$lineas)$lineas[]=$linea;return $lineas;
    }
}
