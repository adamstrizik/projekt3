<?= $this->extend("layout/sablon");?>
<?= $this->section("content");?>



<div class="container my-5">
    
 
    <table class="table table-bordered table-striped text-center">
      <thead class="table-dark">
        <tr>
          <th class="col-country">Země</th>
          <th class="col-name">Název jídla</th>
          <th class="col-type">popularita</th>
          <th class="col-history">Něco o něm</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><span class="fi fi-it"></span></td>
          <td>Pizza</td>
          <td>1.</td>
          <td>Pizza je velký kruhový plát světlého chlebového těsta, nahoře s náplní vyrobenou nejčastěji z rajčat, sýra a dalších rozdílných ingrediencí.</td>
        </tr>
        <tr>
          <td><span class="fi fi-us"></span></td>
          <td>Burger</td>
          <td>2.</td>
          <td>Hamburger je sendvič skládající se z grilované placky mletého masa, housky, sýru, salátu, omáček a rajčete.</td>
        </tr>
        <tr>
          <td><span class="fi fi-jp"></span></td>
          <td>Ramen</td>
          <td>3.</td>
          <td>Rámen či ramen je nudlová polévka, která získala v průběhu 20. století popularitu v Japonsku a odkud se rozšířila do celého světa.</td>
        </tr>
        <tr>
          <td><span class="fi fi-es"></span></td>
          <td>Paella</td>
          <td>4.</td>
          <td>Paella je typické španělské jídlo z rýže, podobné rizotu nebo pilafu. </td>
        </tr>
        <tr>
          <td><span class="fi fi-pl"></span></td>
          <td>Pirohy</td>
          <td>5.</td>
          <td>Pirohy jsou půlkruhovitého, případně trojúhelníkovitého tvaru a mohou být plněny různou nádivkou, od zelí, masa a sýru až po ovoce.</td>
        </tr>
        <tr>
          <td><span class="fi fi-gr"></span></td>
          <td>Moussaka</td>
          <td>6.</td>
          <td>Je zápekaný pokrm skládající se z mletého masa, které je podušené s cibulí a česnekem, dále také lilku, rajčat a bešamelové omáčky.</td>
        </tr>
        <tr>
          <td><span class="fi fi-fr"></span></td>
          <td>Boeuf Bourgignon</td>
          <td>7.</td>
          <td>Je tvořen hovězím dušeným na červeném víně, hovězí vývar, ochucený mrkví, cibulí, česnekem a bylinkami bouquet garni.</td>
        </tr>
        <tr>
          <td><span class="fi fi-de"></span></td>
          <td>Vepřové koleno</td>
          <td>8.</td>
          <td>Maso se předem okoření, nařízne se na kůži, podlévá se a peče se na nízkou až vyšší teplotu.</td>
        </tr>
        <tr>
          <td><span class="fi fi-th"></span></td>
          <td>Tom Kha Gai</td>
          <td>9.</td>
          <td>Thajská kokosová polévka je pikantní a kyselá horká polévka s kokosovým mlékem.</td>
        </tr>
        <tr>
          <td><span class="fi fi-in"></span></td>
          <td>Kuřecí Tikka Massala</td>
          <td>10.</td>
          <td>Jedná se o kousky smaženého marinovaného kuřete podávané s oranžově zbarvenou karí omáčkou.</td>
        </tr>
      </tbody>
    </table>
  </div>            
  
<?= $this->endSection(); ?>