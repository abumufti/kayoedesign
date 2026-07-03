

<p>Assalamu'alaykum wr. wb.</p>

<p>Data berikut mendapatkan penolakan dari Super Administrator : </p>

<?php if (count($events)>0){?>
    <h3>Acara Approval</h3>
    <table>
        <thead>
            <tr>
                <th >No.</th>
                <th >Image</th>
                <th >Type</th>
                <th >Title</th>
                <th >Closed</th>
            </tr>
         </thead>
        <tbody>
          <?php $no=1; foreach ($events as $p =>$value) { ?>
                <tr class="text-wrap">
                    <td ><?= $no ?>.</td>
                    <td >
                        <a href="https://kayoedesign.co.id/<?= $value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['title'] ?> | <?= date('d M Y h:i', strtotime($value['closed'])) ?>" data-gallery="gallery">
                          <img src="https://kayoedesign.co.id/<?= $value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['title'] ?>"/>
                        </a>
                    </td>
                    <td><?= $value['type'] ?></td>
                    <td><?= $value['title'] ?></td>
                    <td><?= date('d M Y h:i', strtotime($value['closed'])) ?></td>
                </tr>
          <?php $no++; } ?>
        </tbody>
    </table>
<?php } ?>

<?php if (count($teams)>0){?>  
    <h3>Tim Ahli Approval</h3>
    <table>
      <thead>
        <tr>
          <th >No.</th>
          <th >Image</th>
          <th >Name</th>
          <th >Title</th>
          <th >Description</th>
        </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach ($teams as $p =>$value) { ?>
          <tr class="text-wrap">
            <td ><?= $no ?>.</td>
            <td >
              <a href="https://kayoedesign.co.id/<?= $value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['name'] ?>" data-gallery="gallery">
                <img src="https://kayoedesign.co.id/<?= $value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['name'] ?>"/>
              </a>
            </td>
            <td><?= $value['name'] ?></td>
            <td><?= $value['title'] ?></td>
            <td><?= $value['description'] ?></td>
          </tr>
        <?php $no++; } ?>
      </tbody>
    </table>
<?php } ?>
  
<?php if (count($testimonies)>0){?>  
    <h3>Testimoni Approval</h3>
    <table>
      <thead>
          <tr>
            <th >No.</th>
            <th >Image</th>
            <th >Alias</th>
            <th >Title</th>
            <th >Sentence</th>
          </tr>
      </thead>
      <tbody>
        <?php $no=1; foreach ($testimonies as $p =>$value) { ?>
            <tr class="text-wrap">
              <td ><?= $no ?>.</td>
              <td >
                <a href="https://kayoedesign.co.id/<?= $value['image'] ?>" data-toggle="lightbox" data-title="<?= $value['alias'] ?>" data-gallery="gallery">
                  <img src="https://kayoedesign.co.id/<?= $value['image'] ?>" width="50" class="img-fluid mb-2" alt="<?= $value['alias'] ?>"/>
                </a>
              </td>
              <td><?= $value['alias'] ?></td>
              <td><?= $value['title'] ?></td>
              <td><?= $value['comment'] ?></td>
            </tr>
        <?php $no++; } ?>
      </tbody>
    </table>
<?php } ?>

<p>Silakan login di <a href="https://kayoedesign.co.id/jahe">sini</a>.</p>

<p>Terima kasih.</p><br>
<p>Salam.</p>
<p>Mentalhelpid.</p>
