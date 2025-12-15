          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Fecha y hora</label>
              <input type="datetime-local" name="date_time" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Lugar del accidente</label>
              <input type="text" name="location" class="form-control">
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Ruta</label>
              <select name="route_id" class="form-select">
                <option value="">Sin ruta</option>
                <?php foreach ($routes as $r): ?>
                  <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">O escribe una nueva ruta:</div>
              <input type="text" name="new_route_name" class="form-control" placeholder="Nueva ruta">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Unidad / vehículo</label>
              <select name="vehicle_id" class="form-select">
                <option value="">Sin unidad</option>
                <?php foreach ($vehicles as $v): ?>
                  <option value="<?= (int)$v['id'] ?>"><?= htmlspecialchars($v['unit_label'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
              </select>
              <div class="form-text">O especifica manualmente:</div>
              <input type="text" name="vehicle_label_text" class="form-control" placeholder="Unidad (número o letra)">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Hechos</label>
            <textarea name="facts" class="form-control" rows="4" required></textarea>
          </div>
          <h6 class="mt-3">Otro vehículo</h6>
          <div class="row">
            <div class="col-md-4 mb-3"><input type="text" name="other_vehicle_plate" class="form-control" placeholder="Placas"></div>
            <div class="col-md-4 mb-3"><input type="text" name="other_vehicle_driver_name" class="form-control" placeholder="Nombre del conductor"></div>
            <div class="col-md-4 mb-3"><input type="text" name="other_vehicle_model" class="form-control" placeholder="Modelo"></div>
            <div class="col-md-4 mb-3"><input type="text" name="other_vehicle_phone" class="form-control" placeholder="Teléfono"></div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <input type="text" name="other_vehicle_insurer_name" class="form-control" placeholder="Aseguradora">
            </div>
            <div class="col-md-6 mb-3"><input type="text" name="other_vehicle_policy_number" class="form-control" placeholder="Póliza"></div>
          </div>
          <h6 class="mt-3">Lesionados y daños</h6>
          <div class="row">
            <div class="col-md-6 mb-3"><textarea name="injured_details" class="form-control" rows="3" placeholder="Lesionados"></textarea></div>
            <div class="col-md-6 mb-3"><textarea name="damages_details" class="form-control" rows="3" placeholder="Daños"></textarea></div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3"><input type="text" name="clinic_transfer_name" class="form-control" placeholder="Clínica de traslado"></div>
            <div class="col-md-6 mb-3"><input type="text" name="dispatched_vehicle_text" class="form-control" placeholder="Vehículo que se envió"></div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3"><input type="text" name="quoted_at_text" class="form-control" placeholder="Cotizado en"></div>
            <div class="col-md-6 mb-3"><input type="text" name="vehicle_responsible_name" class="form-control" placeholder="Responsable del vehículo"></div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3"><input type="number" name="injured_count" class="form-control" min="0" value="0" placeholder="Número de lesionados"></div>
            <div class="col-md-4 mb-3">
              <input type="text" name="workshop_name_text" class="form-control" placeholder="Taller asignado">
            </div>
            <div class="col-md-4 mb-3 form-check mt-4">
              <input type="checkbox" class="form-check-input" id="insurance_intervention" name="insurance_intervention" value="1">
              <label for="insurance_intervention" class="form-check-label">Intervención del seguro</label>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Firma digital</label>
            <canvas id="sigCanvas" width="500" height="150" style="border:1px solid #ccc; border-radius:4px"></canvas>
            <input type="hidden" name="signature_data" id="signature_data">
            <div class="mt-2">
              <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSig()">Limpiar firma</button>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Evidencias fotográficas</label>
            <input type="file" name="photos[]" class="form-control" multiple accept="image/*">
          </div>
          <button type="submit" class="btn btn-primary">Enviar reporte</button>
          <script>
            (function(){
              const c = document.getElementById('sigCanvas');
              const ctx = c.getContext('2d');
              let drawing=false;
              const pos=(e)=>{ const r=c.getBoundingClientRect(); const x=(e.touches?e.touches[0].clientX:e.clientX)-r.left; const y=(e.touches?e.touches[0].clientY:e.clientY)-r.top; return {x,y}; };
              const start=(e)=>{ drawing=true; const p=pos(e); ctx.beginPath(); ctx.moveTo(p.x,p.y); };
              const move=(e)=>{ if(!drawing) return; const p=pos(e); ctx.lineTo(p.x,p.y); ctx.strokeStyle='#000'; ctx.lineWidth=2; ctx.stroke(); };
              const end=()=>{ drawing=false; document.getElementById('signature_data').value=c.toDataURL('image/png'); };
              c.addEventListener('mousedown',start); c.addEventListener('mousemove',move); window.addEventListener('mouseup',end);
              c.addEventListener('touchstart',start,{passive:true}); c.addEventListener('touchmove',move,{passive:true}); window.addEventListener('touchend',end);
              window.clearSig=function(){ ctx.clearRect(0,0,c.width,c.height); document.getElementById('signature_data').value=''; };
            })();
          </script>
