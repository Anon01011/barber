<?php

namespace App\Services\AI;

use App\Models\Salon;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Booking;
use App\Models\Customer;
use Illuminate\Support\Facades\Log;

class AiConsultationEngine
{
    /**
     * AI Hair & Beauty Consultation (Feature 1 & 2)
     * Analyzes customer face shape, hair parameters & occasion against REAL salon database services.
     */
    public function analyzeHairAndBeauty(Salon $salon, array $inputData): array
    {
        $faceShape = strtolower($inputData['face_shape'] ?? 'oval');
        $hairType = strtolower($inputData['hair_type'] ?? 'straight');
        $hairLength = strtolower($inputData['hair_length'] ?? 'medium');
        $ageGroup = $inputData['age_group'] ?? '26-35';
        $occasion = strtolower($inputData['occasion'] ?? 'daily');
        $customerId = $inputData['customer_id'] ?? null;
        $businessType = strtolower($salon->business_type ?? 'salon');

        // Fetch 100% REAL Salon Services with Category from database
        $realServices = Service::with('category')
            ->where('salon_id', $salon->id)
            ->where(function ($q) {
                $q->where('status', 'active')
                  ->orWhere('status', '1')
                  ->orWhereNull('status');
            })
            ->get();

        // Query customer history if available
        $customerHistory = [];
        if ($customerId) {
            $customerHistory = Booking::where('salon_id', $salon->id)
                ->where('customer_id', $customerId)
                ->with('service')
                ->latest()
                ->take(5)
                ->get()
                ->pluck('service.name')
                ->filter()
                ->toArray();
        }

        // Business-type & face-shape aware Recommendation Matrix
        if ($businessType === 'barber') {
            $styles = match ($faceShape) {
                'round' => [
                    'recommended_cuts' => ['High Skin Fade with Textured Crop', 'Angular Quiff', 'Faux Hawk with Taper Fade', 'Pompadour with Tight Sides'],
                    'styling_tip' => 'Keep the sides tight with a high or mid fade and add vertical volume on top to elongate a round face.',
                ],
                'square' => [
                    'recommended_cuts' => ['Classic Crew Cut', 'Buzz Cut with Line-Up', 'Executive Side Part', 'Textured Undercut'],
                    'styling_tip' => 'Clean tapers and structured side parts accentuate a strong jawline. Keep edges crisp.',
                ],
                'heart' => [
                    'recommended_cuts' => ['Side-Swept Quiff', 'Textured Crop with Low Taper', 'Medium Layered Sweep', 'Classic Comb Over'],
                    'styling_tip' => 'Avoid overly tight high fades; a low taper with textured top or light beard balances a wider forehead.',
                ],
                'diamond' => [
                    'recommended_cuts' => ['Textured Fringe with Mid Fade', 'Classic Comb Over', 'Side Part with Taper', 'Modern Pompadour'],
                    'styling_tip' => 'Soften sharp cheekbones with textured fringe or side-parted volume and a clean taper.',
                ],
                default => [ // Oval
                    'recommended_cuts' => ['Skin Fade with Textured Crop', 'Classic Pompadour', 'Taper Fade with Side Part', 'Disconnected Undercut'],
                    'styling_tip' => 'Oval face shapes suit almost every barber cut—from sharp skin fades to classic pompadours.',
                ],
            };
        } else {
            $styles = match ($faceShape) {
                'round' => [
                    'recommended_cuts' => ['Long Layers with Volume', 'Textured Pixie', 'Asymmetrical Bob', 'Curtain Bangs'],
                    'styling_tip' => 'Add height at the crown and soft layers to elongate facial features.',
                ],
                'square' => [
                    'recommended_cuts' => ['Soft Waves with Side Part', 'Long Shag with Bangs', 'Layered Lob', 'Wispy Fringe'],
                    'styling_tip' => 'Soften strong jawlines with textured fringe and loose side-swept waves.',
                ],
                'heart' => [
                    'recommended_cuts' => ['Chin-Length Bob', 'Side-Swept Bangs', 'Medium Waves', 'Deep Side Part'],
                    'styling_tip' => 'Add volume near the chin and jawline to balance a wider forehead.',
                ],
                'diamond' => [
                    'recommended_cuts' => ['Textured Bob', 'Sleek Shoulder Length', 'Side Bangs', 'Chin-Length Shag'],
                    'styling_tip' => 'Accentuate cheekbones while adding fullness at the chin.',
                ],
                default => [ // Oval
                    'recommended_cuts' => ['Classic Layered Cut', 'Blunt Bob', 'Curtain Bangs with Beach Waves', 'Pixie Cut'],
                    'styling_tip' => 'Oval face shapes complement almost any cut, from sleek bobs to voluminous layers.',
                ],
            };
        }

        if ($hairType === 'curly' || $hairType === 'wavy') {
            $styles['styling_tip'] .= ' Use curl-enhancing matte cream or sea-salt spray to define natural texture.';
        } elseif ($occasion === 'wedding' || $occasion === 'corporate') {
            $styles['styling_tip'] .= ' Finish with a light-hold pomade or shine serum for a clean, event-ready look.';
        }

        // Match REAL DB services that fit hair/cut/spa/styling/grooming & Arabic terms
        $hairKeywords = ['cut', 'hair', 'spa', 'style', 'blow', 'trim', 'fade', 'shave', 'beard', 'taper', 'keratin', 'treatment', 'wash', 'groom', 'texture', 'layer', 'قص', 'شعر', 'حلاقة', 'ذقن', 'تصفيف', 'كيراتين', 'سشوار', 'لحية'];
        $matchedDbServices = [];
        foreach ($realServices as $srv) {
            $nameLower = strtolower($srv->name);
            $catLower = strtolower($srv->category->name ?? '');

            $isMatch = false;
            foreach ($hairKeywords as $kw) {
                if (str_contains($nameLower, $kw) || str_contains($catLower, $kw)) {
                    $isMatch = true;
                    break;
                }
            }

            if ($isMatch) {
                $matchedDbServices[] = [
                    'id' => $srv->id,
                    'name' => $srv->name,
                    'price' => format_currency($srv->price),
                    'duration' => "{$srv->duration} mins",
                ];
            }
        }

        // Fallback to top real services if keyword match is empty
        if (empty($matchedDbServices)) {
            foreach ($realServices->take(4) as $srv) {
                $matchedDbServices[] = [
                    'id' => $srv->id,
                    'name' => $srv->name,
                    'price' => format_currency($srv->price),
                    'duration' => "{$srv->duration} mins",
                ];
            }
        }

        return [
            'analysis' => [
                'face_shape' => ucfirst($faceShape),
                'hair_type' => ucfirst($hairType),
                'hair_length' => ucfirst($hairLength),
                'age_group' => $ageGroup,
                'occasion' => ucfirst($occasion),
            ],
            'recommendations' => [
                'hairstyles' => $styles['recommended_cuts'],
                'styling_tip' => $styles['styling_tip'],
                'customer_previous_history' => $customerHistory,
                'matched_salon_services' => array_slice($matchedDbServices, 0, 4),
            ],
            'visual_styles' => $this->resolveHairVisualStyles($styles['recommended_cuts'], $businessType, $faceShape),
        ];
    }

    /**
     * AI Hair Color Recommendation & Maintenance (Feature 3)
     * Matches hair color shades against REAL database services.
     */
    public function analyzeHairColor(Salon $salon, array $inputData): array
    {
        $currentColor = strtolower($inputData['current_color'] ?? 'dark_brown');
        $skinTone = strtolower($inputData['skin_tone'] ?? 'warm');
        $grayPercentage = (int) ($inputData['gray_percentage'] ?? 0);

        // Fetch 100% REAL Salon Color Services
        $colorKeywords = ['color', 'colour', 'dye', 'balayage', 'highlight', 'root', 'toner', 'bleach', 'gloss', 'tint', 'صبغة', 'هايلايت', 'لون', 'تفتيح'];
        $colorServices = Service::with('category')
            ->where('salon_id', $salon->id)
            ->where(function ($q) {
                $q->where('status', 'active')
                  ->orWhere('status', '1')
                  ->orWhereNull('status');
            })
            ->get()
            ->filter(function ($srv) use ($colorKeywords) {
                $n = strtolower($srv->name);
                $cat = strtolower($srv->category->name ?? '');
                foreach ($colorKeywords as $kw) {
                    if (str_contains($n, $kw) || str_contains($cat, $kw)) {
                        return true;
                    }
                }
                return false;
            })
            ->values();

        $colorMatrix = match ($skinTone) {
            'cool' => [
                'shades' => ['Ash Blonde', 'Icy Platinum', 'Cool Espresso', 'Burgundy Wine', 'Muted Mocha'],
                'avoid' => ['Golden Blonde', 'Coppery Red'],
                'tone_description' => 'Cool undertones look stunning with blue/violet base hues that counteract warmth.',
            ],
            'warm' => [
                'shades' => ['Warm Honey Blonde', 'Golden Chestnut', 'Rich Chocolate', 'Copper Bronze', 'Caramel Balayage'],
                'avoid' => ['Ashy Silver', 'Blue Black'],
                'tone_description' => 'Warm undertones complement golden, caramel, and copper shades that enhance natural skin radiance.',
            ],
            default => [ // Neutral
                'shades' => ['Soft Rose Gold', 'Rich Espresso', 'Caramel Highlights', 'Hazelnut Brown', 'Auburn'],
                'avoid' => ['Extreme oversaturated neon tones'],
                'tone_description' => 'Neutral skin tone harmonizes seamlessly with both warm highlights and cool bases.',
            ],
        };

        $dbColorList = [];
        foreach ($colorServices as $srv) {
            $dbColorList[] = [
                'id' => $srv->id,
                'name' => $srv->name,
                'price' => format_currency($srv->price),
                'duration' => "{$srv->duration} mins",
            ];
        }

        // Maintenance schedule calculation
        $maintenanceSchedule = [
            'gloss_toner_touchup' => 'Every 3 to 4 weeks (Maintains vibrancy & neutralizes brassiness)',
            'root_touchup' => $grayPercentage > 30 ? 'Every 3 to 4 weeks' : 'Every 6 weeks',
            'full_balayage_refresh' => 'Every 10 to 12 weeks',
            'home_care_regimen' => 'Sulfate-free color protection shampoo + weekly deep moisture hair mask.',
        ];

        return [
            'current_analysis' => [
                'base_shade' => ucwords(str_replace('_', ' ', $currentColor)),
                'skin_tone' => ucfirst($skinTone),
                'gray_coverage_needed' => $grayPercentage > 0 ? "{$grayPercentage}% Gray Hair" : 'None',
            ],
            'recommendations' => [
                'recommended_shades' => $colorMatrix['shades'],
                'shades_to_avoid' => $colorMatrix['avoid'],
                'undertone_guidance' => $colorMatrix['tone_description'],
                'matched_color_services' => $dbColorList,
                'maintenance_schedule' => $maintenanceSchedule,
            ],
            'visual_styles' => $this->resolveColorVisualStyles($colorMatrix['shades'], $currentColor, $skinTone),
        ];
    }

    /**
     * AI Skin & Beauty Consultation with Medical Disclaimer (Feature 4)
     * Matches skin concern treatments against REAL salon database skincare/facial services.
     */
    public function analyzeSkinAndBeauty(Salon $salon, array $inputData): array
    {
        $rawConcern = strtolower($inputData['skin_concern'] ?? $inputData['concern'] ?? 'dullness');
        $primaryConcern = match ($rawConcern) {
            'acne' => 'acne_prone',
            'hydration' => 'dehydration',
            default => $rawConcern,
        };
        $skinType = strtolower($inputData['skin_type'] ?? 'combination');
        $faceShape = strtolower($inputData['face_shape'] ?? 'oval');
        $businessType = strtolower($salon->business_type ?? 'salon');
        $hasMedicalCondition = !empty($inputData['has_medical_condition']) || in_array($primaryConcern, ['severe_acne', 'eczema', 'psoriasis', 'open_wounds', 'dermatitis']);

        // Query REAL facial/skincare/beard services from Database for this salon
        $skinKeywords = $businessType === 'barber'
            ? ['beard', 'shave', 'facial', 'cleanup', 'tan', 'peel', 'mask', 'scrub', 'acne', 'charcoal', 'hydra', 'تنظيف', 'بشرة', 'ذقن', 'لحية']
            : ['facial', 'cleanup', 'skin', 'glow', 'tan', 'peel', 'mask', 'scrub', 'acne', 'hydra', 'derma', 'تنظيف', 'بشرة', 'ماسك', 'نضارة'];

        $facialServices = Service::with('category')
            ->where('salon_id', $salon->id)
            ->where(function ($q) {
                $q->where('status', 'active')
                  ->orWhere('status', '1')
                  ->orWhereNull('status');
            })
            ->get()
            ->filter(function ($srv) use ($skinKeywords, $businessType) {
                $n = strtolower($srv->name);
                $cat = strtolower($srv->category->name ?? '');
                // Avoid matching "Skin Fade" as a skin/facial treatment
                if ($businessType === 'barber' && str_contains($n, 'fade')) {
                    return false;
                }
                foreach ($skinKeywords as $kw) {
                    if (str_contains($n, $kw) || str_contains($cat, $kw)) {
                        return true;
                    }
                }
                return false;
            })
            ->values();

        $dbFacialList = [];
        foreach ($facialServices as $srv) {
            $dbFacialList[] = [
                'id' => $srv->id,
                'name' => $srv->name,
                'price' => format_currency($srv->price),
                'duration' => "{$srv->duration} mins",
            ];
        }

        // Base regimen advice
        $homeCare = match ($primaryConcern) {
            'acne_prone', 'breakouts' => 'Non-comedogenic moisturizer, oil-free salicylic cleanser, daily mineral sunscreen SPF 50.',
            'pigmentation', 'dark_spots' => 'Niacinamide serum, Vitamin C antioxidant serum, broad-spectrum sunscreen.',
            'dehydration', 'dryness' => 'Ceramide moisture cream, hydrating facial toner mist, gentle creamy cleanser.',
            'aging', 'fine_lines' => 'Retinol night cream, peptide serums, daily SPF 50 sun protection.',
            'sensitivity' => 'Fragrance-free gentle cleanser, barrier-repair ceramide balm, soothing aloe/centella gel.',
            default => 'Daily cleanser, light hydration lotion, weekly gentle exfoliating scrub.',
        };

        // Beard grooming recommendations for Barbers & Hybrid salons
        $beardRecommendation = null;
        $imageKeywords = [$primaryConcern, 'facial', 'skin'];
        if (in_array($businessType, ['barber', 'both'], true)) {
            $beardRecommendation = match ($faceShape) {
                'round' => 'Angular Goatee or Tapered Full Beard — adds length and sharpens jawline definition.',
                'square' => 'Short Designer Stubble or Rounded Full Beard — softens strong corners while keeping edges sharp.',
                'heart' => 'Full Chin Beard or Classic Boxed Beard — adds fullness to the lower jawline.',
                'diamond' => 'Full Beard with Short Sides — balances cheekbones and widens the chin.',
                default => 'Short Boxed Beard or Heavy Stubble — versatile clean lines that frame an oval face.',
            };
            $imageKeywords = ['beard', 'beard trim', 'fade beard', 'facial'];
        }

        // Medical Disclaimer triggers
        $medicalDisclaimer = null;
        if ($hasMedicalCondition) {
            $medicalDisclaimer = [
                'is_triggered' => true,
                'title' => 'Professional Medical / Dermatologist Advisory',
                'message' => 'Based on the skin characteristics indicated (active inflammation, severe acne, eczema, or lesions), salon cosmetic treatments are NOT a substitute for professional medical care. We strongly advise consulting a board-certified dermatologist for medical evaluation prior to undergoing facial or chemical skin procedures.',
            ];
        }

        return [
            'skin_profile' => [
                'skin_type' => ucfirst($skinType),
                'primary_concern' => ucwords(str_replace('_', ' ', $primaryConcern)),
                'business_mode' => ucfirst($businessType),
            ],
            'beard_recommendation' => $beardRecommendation,
            'matched_salon_treatments' => $dbFacialList,
            'home_care_routine' => $homeCare,
            'medical_disclaimer' => $medicalDisclaimer,
            'image_keywords' => $imageKeywords,
            'visual_styles' => $this->resolveBeardAndSkinVisualStyles($businessType, $faceShape, $primaryConcern),
        ];
    }

    /**
     * Resolve High-Resolution Visual Style Cards for Haircuts & Fades
     */
    protected function resolveHairVisualStyles(array $cuts, string $businessType, string $faceShape): array
    {
        $catalog = [
            'High Skin Fade with Textured Crop' => [
                'name' => 'High Skin Fade with Textured Crop',
                'category' => 'Fade & Crop',
                'image_url' => 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80',
                'description' => 'Blunt textured top with high scalp-tight fade. Creates vertical elongation and a sharp masculine silhouette.',
                'best_for' => 'Round & Oval face shapes; Straight, Wavy or Thick hair.',
                'maintenance' => 'High upkeep (every 1-2 weeks). Use matte texture powder or clay.',
            ],
            'Angular Quiff' => [
                'name' => 'Angular Quiff',
                'category' => 'Modern Volume',
                'image_url' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=600&q=80',
                'description' => 'Brushed up and back with textured angled lift. Adds instant height and sharp profile.',
                'best_for' => 'Round, Square, and Heart face shapes.',
                'maintenance' => 'Daily styling with hair dryer and medium-hold pomade.',
            ],
            'Faux Hawk with Taper Fade' => [
                'name' => 'Faux Hawk with Taper Fade',
                'category' => 'Edgy Taper',
                'image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'description' => 'Tapered temples with central textured ridge. Sporty, fresh, and modern profile.',
                'best_for' => 'Oval, Diamond, and Round faces.',
                'maintenance' => 'Medium upkeep. Style with matte styling wax.',
            ],
            'Pompadour with Tight Sides' => [
                'name' => 'Pompadour with Tight Sides',
                'category' => 'Classic Heritage',
                'image_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
                'description' => 'Voluminous swept front with clipper-faded sides. Timeless executive luxury.',
                'best_for' => 'Oval and Square face shapes.',
                'maintenance' => 'Daily styling with water-based pomade.',
            ],
            'Classic Crew Cut' => [
                'name' => 'Classic Crew Cut',
                'category' => 'Clean Minimalist',
                'image_url' => 'https://images.unsplash.com/photo-1605497788044-5a32c7078486?auto=format&fit=crop&w=600&q=80',
                'description' => 'Graduated short taper from front to crown. Effortless, clean, and masculine.',
                'best_for' => 'Square, Oval, and Diamond faces.',
                'maintenance' => 'Low maintenance (wash and go).',
            ],
            'Buzz Cut with Line-Up' => [
                'name' => 'Buzz Cut with Line-Up',
                'category' => 'Sharp Military',
                'image_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=600&q=80',
                'description' => 'Uniform short clip with razor-sharp temple edge-up and temple taper.',
                'best_for' => 'Square and Chiseled jawlines.',
                'maintenance' => 'Bi-weekly razor touch-up.',
            ],
            'Executive Side Part' => [
                'name' => 'Executive Side Part',
                'category' => 'Corporate Classic',
                'image_url' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=600&q=80',
                'description' => 'Precision comb part line with scissor-over-comb taper on sides.',
                'best_for' => 'Professional & Corporate settings.',
                'maintenance' => 'Comb and shine pomade finish.',
            ],
            'Textured Undercut' => [
                'name' => 'Textured Undercut',
                'category' => 'Disconnected Fade',
                'image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'description' => 'Disconnected length on top with high skin-fade undercut underneath.',
                'best_for' => 'Thick and coarse hair types.',
                'maintenance' => 'Bi-weekly side refresh.',
            ],
            'Skin Fade with Textured Crop' => [
                'name' => 'Skin Fade with Textured Crop',
                'category' => 'Urban Signature',
                'image_url' => 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80',
                'description' => 'European forward crop with drop fade down to skin at the nape.',
                'best_for' => 'Versatile for all face shapes.',
                'maintenance' => 'Matte styling clay or sea-salt spray.',
            ],
            'Long Layers with Volume' => [
                'name' => 'Long Layers with Volume',
                'category' => 'Voluminous Flow',
                'image_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80',
                'description' => 'Feathered face-framing layers that elongate round faces and add natural movement.',
                'best_for' => 'Round & Heart face shapes; Wavy or Straight hair.',
                'maintenance' => 'Trim every 8-10 weeks; blow-dry with round brush.',
            ],
            'Textured Bob' => [
                'name' => 'Textured Bob / Lob',
                'category' => 'Chic Parisian',
                'image_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=600&q=80',
                'description' => 'Collarbone-grazing textured blunt bob with soft razored ends.',
                'best_for' => 'Oval, Square, and Diamond face shapes.',
                'maintenance' => 'Trim every 6 weeks; style with texture spray.',
            ],
            'Curtain Bangs with Beach Waves' => [
                'name' => 'Curtain Bangs with Beach Waves',
                'category' => 'Boho Glamour',
                'image_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80',
                'description' => '70s-inspired parted fringe blending effortlessly into soft beachy curls.',
                'best_for' => 'Wider foreheads, High cheekbones, Heart shapes.',
                'maintenance' => 'Bangs trim every 3-4 weeks.',
            ],
            'Pixie Cut' => [
                'name' => 'Modern Textured Pixie',
                'category' => 'Bold Statement',
                'image_url' => 'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=600&q=80',
                'description' => 'Tapered nape with wispy textured crown layers and micro fringe.',
                'best_for' => 'Oval and Petite facial features.',
                'maintenance' => 'Precision cut upkeep every 4-5 weeks.',
            ],
        ];

        $results = [];
        foreach ($cuts as $cut) {
            if (isset($catalog[$cut])) {
                $results[] = $catalog[$cut];
            } else {
                $results[] = [
                    'name' => $cut,
                    'category' => ($businessType === 'barber' ? 'Barber Cut' : 'Salon Cut'),
                    'image_url' => ($businessType === 'barber'
                        ? 'https://images.unsplash.com/photo-1622286342621-4bd786c2447c?auto=format&fit=crop&w=600&q=80'
                        : 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=600&q=80'),
                    'description' => "Recommended {$cut} customized for a {$faceShape} face shape.",
                    'best_for' => ucfirst($faceShape) . ' face shape balance.',
                    'maintenance' => 'Consult with chairside stylist.',
                ];
            }
        }

        return $results;
    }

    /**
     * Resolve High-Resolution Visual Cards for Beard Grooming & Skin Care
     */
    protected function resolveBeardAndSkinVisualStyles(string $businessType, string $faceShape, string $concern): array
    {
        $cards = [];

        if (in_array($businessType, ['barber', 'both'], true)) {
            $beardStyles = [
                'round' => [
                    'name' => 'Angular Goatee & Sharp Mustache',
                    'category' => 'Beard Sculpting',
                    'image_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Clean-shaven cheeks with a sharp geometric goatee. Visually adds length to a rounder face.',
                    'best_for' => 'Round & Oval face shapes.',
                    'maintenance' => 'Clean cheek shave every 2-3 days.',
                ],
                'square' => [
                    'name' => 'Heavy Designer Stubble',
                    'category' => 'Stubble & Edge',
                    'image_url' => 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Uniform 4mm stubble with razor-faded neckline. Accentuates masculine jawlines without crowding.',
                    'best_for' => 'Square and Chiseled jawlines.',
                    'maintenance' => 'Trim every 3 days; exfoliate skin.',
                ],
                'heart' => [
                    'name' => 'Classic Boxed Beard',
                    'category' => 'Executive Beard',
                    'image_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Squared-off bottom and crisp side borders. Fills out narrower chin structures.',
                    'best_for' => 'Heart and Triangular faces.',
                    'maintenance' => 'Bi-weekly barber trim; daily balm.',
                ],
                'diamond' => [
                    'name' => 'Tapered Full Beard',
                    'category' => 'Full Sculpted Beard',
                    'image_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Sideburns faded into dense jawline hair. Balances cheekbone prominence.',
                    'best_for' => 'Diamond and Oval faces.',
                    'maintenance' => 'Daily argan beard oil + weekly shaping.',
                ],
                'default' => [
                    'name' => 'Short Boxed Beard',
                    'category' => 'Executive Beard',
                    'image_url' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=600&q=80',
                    'description' => 'Versatile clean-lined beard with sharp cheek borders and 10mm length.',
                    'best_for' => 'Oval & Versatile face shapes.',
                    'maintenance' => 'Weekly cheek razor shave.',
                ],
            ];

            $cards[] = $beardStyles[$faceShape] ?? $beardStyles['default'];
        }

        // Facial / Skincare card
        $cards[] = [
            'name' => 'Deep Cleansing & Detox Facial',
            'category' => 'Skin Therapy',
            'image_url' => 'https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?auto=format&fit=crop&w=600&q=80',
            'description' => 'Warm steam, ultrasonic pore extraction, and cold-compress calming mask tailored for ' . ucwords(str_replace('_', ' ', $concern)) . '.',
            'best_for' => ucwords(str_replace('_', ' ', $concern)) . ' skin profile.',
            'maintenance' => 'Recommended once every 3 to 4 weeks.',
        ];

        return $cards;
    }

    /**
     * Resolve High-Resolution Visual Cards for Hair Color & Shades
     */
    protected function resolveColorVisualStyles(array $shades, string $currentColor, string $skinTone): array
    {
        $cards = [];
        $colorImages = [
            'Balayage' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80',
            'Mocha' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=600&q=80',
            'Auburn' => 'https://images.unsplash.com/photo-1580618672591-eb180b1a973f?auto=format&fit=crop&w=600&q=80',
            'Honey' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80',
        ];

        foreach (array_slice($shades, 0, 3) as $shade) {
            $matchedImg = 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=600&q=80';
            foreach ($colorImages as $key => $img) {
                if (stripos($shade, $key) !== false) {
                    $matchedImg = $img;
                    break;
                }
            }

            $cards[] = [
                'name' => $shade,
                'category' => 'Hair Color Formula',
                'image_url' => $matchedImg,
                'description' => "Dimensional color shade formulated for {$skinTone} undertones over natural {$currentColor}.",
                'best_for' => ucfirst($skinTone) . ' undertones.',
                'maintenance' => 'Gloss/Toner refresh every 4 weeks; Sulfate-free shampoo.',
            ];
        }

        return $cards;
    }
}
