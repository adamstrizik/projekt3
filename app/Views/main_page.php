<?= $this->extend("layout/sablon");?>
<?= $this->section("content");?>
<br>
<h1 class = "center">Jídlo</h1>
<br>
<div id="demo" class="carousel slide" data-bs-ride="carousel">


<div class="carousel-indicators">
  
  <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
  <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
  <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
</div>


<div class="carousel-inner">
  <div class="col-xl-12">
    <div class="row">
      <div class="carousel-item active">
        <div class="row">
        <div class="col-6">
          
        <img src="papanum/1132x637-1-227-24-beautyshot-1132x637-Hovezi-burger-kopie.jpeg" alt="Burgir"
          class="d-block" style="width:100%">
          
        </div>
        <div class="col-6">
          
        <p>Burgr symbolizuje stabilitu, ochranu a moc. Je to místo, které dokáže odolávat vnějším hrozbám, což je jeden z důvodů, proč je často využíván v literatuře a filmech jako metafora pro bezpečí nebo izolaci.</p>
          
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <div class="row">
          <div class="col-6">
            
          <img src="papanum/1132x637-1-669-22-beautyshot-1132x637-o-salatech.jpeg" alt="s"
            class="d-block" style="width:100%">
            
          </div>
          <div class="col-6">
            
          <p class="">Existuje mnoho druhů salátů, které se liší podle regionu, složení a způsobu přípravy. Některé jsou lehké a osvěžující, jiné mohou být těžší a vydatné.</p>
            
            </div>
          </div>
      </div>
      <div class="carousel-item">
        <div class="row">
          <div class="col-6">
            
          <img src="papanum/domaci-langose-221020-1920-1080-nw.jpg" alt="Burgir"
            class="d-block" style="width:100%">
            
          </div>
          <div class="col-6">
            
          <p class="">Langoš je lahodné a vysoce oblíbené jídlo, které nabízí neomezené možnosti pro experimentování s přísadami a dresinky.</p>
            
            </div>
          </div>
      </div>
    </div>
  </div>
</div>



<button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
  <span class="carousel-control-prev-icon"></span>
</button>
<button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
  <span class="carousel-control-next-icon"></span>
</button>
</div>
</div> 


<?= $this->endSection(); ?>




