<?php 

// A COMPLETER
// fonction de mise à jour 
// - de l'index inversé $index
// - et du tableau $df 
// compte-tenu de la présence du terme $term dans le document $iddoc
function maj(&$index,&$df,$term,$iddoc)
{
	if (isset($index[$term]))
	{
		if (isset($index[$term][$iddoc]))
		{
            $index[$term][$iddoc]++;
		}
		else
		{
            $index[$term][$iddoc]=1;
            $df[$term]++;
		}
	}
	else
	{
            $index[$term][$iddoc]=1;
            $df[$term] = 1;
	}
}

// A COMPLETER
// fonction de construction de l'index inversé 	
function construction_index_inverse($docs,&$index,&$df)
{
	foreach ($docs as $key => $doc){
        foreach ($doc as $terme){
            maj($index,$df,$terme,$key);
        }
    }
}
?>