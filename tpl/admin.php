<style>
    .form-group {
        display: flex;
        justify-content: start;
        align-items: flex-start;
        margin-bottom: 0.3rem;
        padding-bottom: 0.3rem;
        flex-wrap: wrap;
        border-bottom: 1px solid #ccc;

        &>label {
            width: clamp(10rem, 30%, 20rem);
            flex-shrink: 0;
        }

        & input[type=text],
        & textarea {
            width: auto;
            flex-grow: 1;
        }

        & textarea {
            min-height: 7rem;
        }

    }
</style>

<form method="post">

    <h1>ChoasZoneCamp View</h1>

    <?php foreach ($data as $key => $value) { ?>
        <div class="form-group">
            <label><?php echo $key ?></label>

            <?php if (in_array($key, ['use_view'])) { ?>
                <input type="checkbox" value="1" name="data[<?php echo $key ?>]" <?php echo empty($value) ? '' : 'checked="checked"' ?> />
            <?php } elseif (in_array($key, ['intro', 'choaszoone_content'])) { ?>
                <textarea name="data[<?php echo $key ?>]"><?php echo $value ?></textarea>
            <?php } else { ?>
                <input type="text" name="data[<?php echo $key ?>]" value="<?php echo htmlspecialchars($value) ?: '' ?>" />
            <?php } ?>
        </div>
    <?php } ?>

    <div>
        <button type="submit">Speichern</button>
        <a href="<?php echo  wl($ID, []); ?>">Zur Ansicht</a>
    </div>

</form>