
<?php


use yii\helpers\Url;


?>
<p>Assalamu'alaykum wr. wb.</p>

<p>Data berikut membutuhkan persetujuan Super Administrator : </p>

<?php if (count($iklans)>0){?>
    <h3>Iklan Approval</h3>
    <table>
        <thead>
            <tr>
                <th >No.</th>
                <th >Image</th>
                <th >Name</th>
                <th >Status</th>
            </tr>
         </thead>
        <tbody>
          <?php $no=1; foreach ($iklans as $p =>$value) { ?>
                <tr class="text-wrap">
                    <td ><?= $no ?></td>
                    <td >
                      <a href="<?= 'https://edu.moevti.com/'.$value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['name'] ?>" data-gallery="gallery">
                        <img src="<?= 'https://edu.moevti.com/'.$value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['name'] ?>"/>
                      </a>
                    </td>
                    <td><?= $value['name'] ?></td>
                    <td><?= $value['status'] ?></td>
                </tr>
          <?php $no++; } ?>
        </tbody>
    </table>
<?php } ?>

<?php if (count($products)>0){?>  
    <h3>Product Approval</h3>
    <table>
      <thead>
        <tr>
          <th >No.</th>
          <th >Image</th>
          <th >Type</th>
          <th >Description</th>
          <th >Status</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach ($products as $p =>$value) { ?>
          <tr class="text-wrap">
            <td ><?= $no ?></td>
            <td >
              <a href="<?= 'https://edu.moevti.com/'.$value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['type'] ?>" data-gallery="gallery">
                <img src="<?= 'https://edu.moevti.com/'.$value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['type'] ?>"/>
              </a>
            </td>
            <td><?= $value['type'] ?></td>
            <td><?= $value['description'] ?></td>
            <td><?= $value['status'] ?></td>
          </tr>
        <?php $no++; } ?>
      </tbody>
    </table>
<?php } ?>
  
<?php if (count($projects)>0){?>  
    <h3>Project Approval</h3>
    <table>
      <thead>
          <tr>
            <th >No.</th>
            <th >Product</th>
            <th >Project</th>
            <th >Client</th>
            <th >Image 1</th>
            <th >Image 2</th>
            <th >Image 3</th>
            <th >Description</th>
            <th >Status</th>
          </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach ($projects as $p =>$value) { ?>
            <tr class="text-wrap">
              <td ><?= $no ?></td>
              <td><?= $value['product']['type']?></td>
              <td><?= $value['name'] ?></td>
              <td><?= $value['client'] ?></td>
              <td >
                <?php if($value['image1'] !='-'){ ?>
                  <a href="<?= 'https://edu.moevti.com/'.$value['image1'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                    <img src="<?= 'https://edu.moevti.com/'.$value['image1'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                  </a>
                <?php } ?>
              </td>
              <td >
                <?php if($value['image2'] !='-'){ ?>
                  <a href="<?= 'https://edu.moevti.com/'.$value['image2'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                    <img src="<?= 'https://edu.moevti.com/'.$value['image2'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                  </a>
                <?php } ?>
              </td>
              <td>
                <?php if($value['image3'] !='-'){ ?>
                <a href="<?= 'https://edu.moevti.com/'.$value['image3'] ?>" data-toggle="lightbox" data-title="<?= $value['client'] ?>" data-gallery="gallery">
                  <img src="<?= 'https://edu.moevti.com/'.$value['image3'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['client'] ?>"/>
                </a>
                <?php } ?>
              </td>
              <td><?= $value['description'] ?></td>
              <td><?= $value['status'] ?></td>
            </tr>
        <?php $no++; } ?>
      </tbody>
    </table>
<?php } ?>

<p>Silakan login di <a href="https://kayoedesign.co.id/jahe">sini</a>.</p>

<p>Terima kasih.</p><br>
<p>Salam.</p>
<p>Mentalhelpid.</p>
