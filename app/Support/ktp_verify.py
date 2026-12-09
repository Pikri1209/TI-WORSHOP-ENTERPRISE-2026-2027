import json
import sys
import cv2
import numpy as np


def main():
    if len(sys.argv) < 2:
        sys.exit(1)

    path = sys.argv[1]
    img = cv2.imread(path, cv2.IMREAD_COLOR)
    if img is None:
        sys.exit(2)

    # Hitung ketajaman Laplacian pada resolusi 480x304 agar blur parah tetap terdeteksi
    sharp_img = cv2.resize(img, (480, 304), interpolation=cv2.INTER_AREA).astype(np.float32)
    sg = 0.299 * sharp_img[:, :, 2] + 0.587 * sharp_img[:, :, 1] + 0.114 * sharp_img[:, :, 0]
    lap = cv2.Laplacian(sg[int(304 * 0.16):int(np.ceil(304 * 0.86)), int(480 * 0.10):int(np.ceil(480 * 0.68))], cv2.CV_32F)
    sharpness_lap_var = float(np.var(lap))

    w, h = 240, 152
    resized = cv2.resize(img, (w, h), interpolation=cv2.INTER_AREA).astype(np.float32)

    b = resized[:, :, 0]
    g = resized[:, :, 1]
    r = resized[:, :, 2]

    luma_full = 0.299 * r + 0.587 * g + 0.114 * b

    hsv = cv2.cvtColor(resized.astype(np.uint8), cv2.COLOR_BGR2HSV)
    hue = hsv[:, :, 0].astype(np.float32) * 2.0
    sat = hsv[:, :, 1].astype(np.float32) / 255.0
    val = hsv[:, :, 2].astype(np.float32) / 255.0

    maxc = np.maximum(np.maximum(r, g), b)
    minc = np.minimum(np.minimum(r, g), b)
    chroma = maxc - minc

    colorful = (chroma >= 18.0) & (sat >= 0.11) & (val >= 0.16)
    cyan_push = (b - r) + 0.5 * (g - r)
    ktp_blue = (
        (hue >= 148.0) & (hue <= 248.0)
        & (sat >= 0.075)
        & (chroma >= 12.0)
        & (val >= 0.25)
        & (cyan_push >= 10.0)
    )
    photo_tone = (
        (chroma >= 16.0)
        & (sat >= 0.13)
        & (val >= 0.16)
        & ((hue <= 42.0) | (hue >= 320.0) | ((hue >= 190.0) & (hue <= 255.0)))
    )

    x0, x1 = int(w * 0.10), int(np.ceil(w * 0.90))
    y0, y1 = int(h * 0.12), int(np.ceil(h * 0.88))

    rc = r[y0:y1, x0:x1]
    gc = g[y0:y1, x0:x1]
    bc = b[y0:y1, x0:x1]
    core_luma = luma_full[y0:y1, x0:x1]
    mean_luma = float(np.mean(core_luma))
    core_luma_std = float(np.std(core_luma))
    near_white_ratio = float(np.mean((rc > 235) & (gc > 235) & (bc > 235)))
    core_colorful_ratio = float(np.mean(colorful[y0:y1, x0:x1]))

    denom_full = np.maximum(40.0, luma_full)
    norm_br = (b - r) / denom_full
    norm_gr = (g - r) / denom_full

    norm_br_core = norm_br[y0:y1, x0:x1]
    norm_gr_core = norm_gr[y0:y1, x0:x1]
    norm_color_spread = float(max(
        np.percentile(norm_br_core, 90) - np.percentile(norm_br_core, 10),
        np.percentile(norm_gr_core, 90) - np.percentile(norm_gr_core, 10),
    ))

    dx0, dx1 = int(w * 0.10), int(np.ceil(w * 0.68))
    dy0, dy1 = int(h * 0.16), int(np.ceil(h * 0.86))
    ktp_blue_data_ratio = float(np.mean(ktp_blue[dy0:dy1, dx0:dx1]))
    data_dark_ink_ratio = float(np.mean(luma_full[dy0:dy1, dx0:dx1] < 98.0))

    gx = np.abs(luma_full[:, 1:] - luma_full[:, :-1])
    gy = np.abs(luma_full[1:, :] - luma_full[:-1, :])
    edge_sum = gx[:-1, :] + gy[:, :-1]
    text_edge_ratio = float(np.mean(edge_sum[dy0:min(dy1, h - 1), dx0:min(dx1, w - 1)] >= 26.0))

    ix0, ix1 = int(w * 0.20), int(np.ceil(w * 0.64))
    iy0, iy1 = int(h * 0.24), int(np.ceil(h * 0.78))
    inner_blue_data_ratio = float(np.mean(ktp_blue[iy0:iy1, ix0:ix1]))

    if_x1 = int(np.ceil(w * 0.86))
    norm_br_inner = norm_br[iy0:iy1, ix0:if_x1]
    inner_norm_spread = float(np.percentile(norm_br_inner, 90) - np.percentile(norm_br_inner, 10))

    px0, px1 = int(w * 0.62), int(np.ceil(w * 0.94))
    py0, py1 = int(h * 0.18), int(np.ceil(h * 0.84))
    photo_zone_color_ratio = float(np.mean(photo_tone[py0:py1, px0:px1]))

    print(json.dumps({
        'mean_luma': mean_luma,
        'near_white_ratio': near_white_ratio,
        'core_luma_std': core_luma_std,
        'core_colorful_ratio': core_colorful_ratio,
        'ktp_blue_data_ratio': ktp_blue_data_ratio,
        'inner_blue_data_ratio': inner_blue_data_ratio,
        'photo_zone_color_ratio': photo_zone_color_ratio,
        'norm_color_spread': norm_color_spread,
        'inner_norm_spread': inner_norm_spread,
        'text_edge_ratio': text_edge_ratio,
        'sharpness_lap_var': sharpness_lap_var,
        'data_dark_ink_ratio': data_dark_ink_ratio,
    }))


if __name__ == '__main__':
    main()
