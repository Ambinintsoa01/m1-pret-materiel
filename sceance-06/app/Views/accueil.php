<h2 class="mb-4">Équipements par état</h2>
<p>Bienvenue sur le système de prêt de matériel.</p>

<table class="table">
  <thead>
    <tr>
      <th scope="col">État</th>
      <th scope="col">Nombre d’équipements</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($comptages as $comptage): ?>
      <tr>
        <td><?= e($comptage['etat']) ?></td>
        <td><?= (int) $comptage['nombre'] ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
