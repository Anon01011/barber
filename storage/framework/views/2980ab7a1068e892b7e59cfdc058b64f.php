<?php if(auth()->user()->salon): ?>
                                            <?php
                                                $tenantSalon = auth()->user()->salon;
                                                $isOnTrial = method_exists($tenantSalon, 'isOnTrial') && $tenantSalon->isOnTrial();
                                                $trialDays = method_exists($tenantSalon, 'trialDaysLeft')
                                                    ? $tenantSalon->trialDaysLeft()
                                                    : ($tenantSalon->trial_ends_at ? (int) now()->startOfDay()->diffInDays($tenantSalon->trial_ends_at->copy()->startOfDay(), false) : null);
                                            ?>
                                            <?php if($isOnTrial): ?>
                                                <span class="badge bg-warning text-dark px-2 py-1 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                                    <i class="fas fa-hourglass-half me-1"></i>
                                                    <?php if($trialDays !== null && $trialDays > 0): ?>
                                                        Trial: <?php echo e($trialDays); ?> <?php echo e(Str::plural('day', $trialDays)); ?> left
                                                    <?php elseif($trialDays === 0): ?>
                                                        Trial: Expires today
                                                    <?php else: ?>
                                                        Trial: Expired
                                                    <?php endif; ?>
                                                </span>
                                            <?php elseif($tenantSalon->plan): ?>
                                                <span class="badge px-2 py-1 rounded-pill" style="background: rgba(255,255,255,0.2); color: #fff; font-size: 0.7rem; border: 1px solid rgba(255,255,255,0.3);">
                                                    <i class="fas fa-award me-1 text-warning"></i> <?php echo e($tenantSalon->plan->name); ?>

                                                </span>
                                            <?php endif; ?>
                                        <?php endif; ?><?php /**PATH C:\Ketan\projects\barber\storage\framework\views/52c6eb384f0abb13a7d43052a300713f.blade.php ENDPATH**/ ?>