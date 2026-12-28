<?php if ($errors): ?>
  <ul class="errors">
    <?php foreach ($errors as $error): ?>
      <li><?= h($error) ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value="<?= h($data['title']) ?>">

  <label for="description">Description</label>
  <textarea id="description" name="description" rows="3"><?= h($data['description']) ?></textarea>

  <?php if (!empty($currentImage)): ?>
    <p>Current image:</p>
    <img src="<?= h(imageSrc($currentImage)) ?>" alt="Current course image" class="form-preview">
  <?php endif; ?>

  <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
  <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

  <label for="alt">Image description (alt text)</label>
  <input type="text" id="alt" name="alt" value="<?= h($data['alt']) ?>">

  <label for="weeks">Duration (weeks)</label>
  <input type="number" id="weeks" name="weeks" min="1" max="52" value="<?= h($data['weeks']) ?>">

  <label for="lessons">Lessons</label>
  <input type="number" id="lessons" name="lessons" min="1" max="200" value="<?= h($data['lessons']) ?>">

  <label for="subject">Subject</label>
  <select id="subject" name="subject">
    <option value="">Choose a subject</option>
    <?php foreach ($subjects as $s): ?>
      <option value="<?= (int) $s['SubjectID'] ?>"
        <?= (string) $s['SubjectID'] === (string) $data['subject'] ? 'selected' : '' ?>>
        <?= h($s['SubjectName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label for="level">Level</label>
  <select id="level" name="level">
    <option value="">Choose a level</option>
    <?php foreach ($levels as $l): ?>
      <option value="<?= (int) $l['LevelID'] ?>"
        <?= (string) $l['LevelID'] === (string) $data['level'] ? 'selected' : '' ?>>
        <?= h($l['LevelName']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <div class="actions">
    <button type="submit"><?= h($buttonText) ?></button>
    <a href="index.php">Cancel</a>
  </div>
</form>