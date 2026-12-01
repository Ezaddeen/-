import json
import os
import sys

import cv2
import numpy as np
from PIL import Image


def clip_search(upload_path, candidates):
    model_id = os.environ.get("VISUAL_SEARCH_CLIP_MODEL")
    if not model_id:
        return None

    try:
        from transformers import CLIPModel, CLIPProcessor
        import torch

        model = CLIPModel.from_pretrained(model_id, local_files_only=True)
        processor = CLIPProcessor.from_pretrained(model_id, local_files_only=True)
        model.eval()

        texts = [
            f"{item['name']}، {item['category']}، {item['description']}، {item['artisan']}"
            for item in candidates
        ]
        with Image.open(upload_path) as source:
            pil_image = source.convert("RGB")

        inputs = processor(
            text=texts,
            images=pil_image,
            return_tensors="pt",
            padding=True,
        )
        with torch.inference_mode():
            features = model(**inputs)
            image_features = features.image_embeds / features.image_embeds.norm(p=2, dim=-1, keepdim=True)
            text_features = features.text_embeds / features.text_embeds.norm(p=2, dim=-1, keepdim=True)
            scores = (image_features @ text_features.T).squeeze(0).tolist()

        return [float(score) for score in scores]
    except Exception as exc:
        print(f"CLIP unavailable; using image-color similarity: {exc}", file=sys.stderr)
        return None


def perceptual_search(upload_path, candidates):
    with Image.open(upload_path) as source:
        upload = cv2.cvtColor(np.asarray(source.convert("RGB")), cv2.COLOR_RGB2HSV)
    upload_hist = cv2.calcHist([upload], [0, 1], None, [18, 8], [0, 180, 0, 256])
    cv2.normalize(upload_hist, upload_hist, alpha=1, norm_type=cv2.NORM_L1)

    ranked = []
    for item in candidates:
        image_path = str(item.get("image_path", ""))
        if not image_path:
            continue
        try:
            with Image.open(image_path) as source:
                catalog = cv2.cvtColor(np.asarray(source.convert("RGB")), cv2.COLOR_RGB2HSV)
        except (OSError, ValueError):
            continue

        catalog_hist = cv2.calcHist([catalog], [0, 1], None, [18, 8], [0, 180, 0, 256])
        cv2.normalize(catalog_hist, catalog_hist, alpha=1, norm_type=cv2.NORM_L1)
        correlation = cv2.compareHist(upload_hist, catalog_hist, cv2.HISTCMP_CORREL)
        ranked.append((item, max(0.0, (float(correlation) + 1.0) / 2.0)))

    return ranked


def main():
    if len(sys.argv) < 3:
        raise SystemExit("usage: visual_search.py <image> <candidates-json>")

    upload_path = sys.argv[1]
    with open(sys.argv[2], encoding="utf-8") as payload_file:
        payload = json.load(payload_file)
    candidates = payload["candidates"]
    scores = clip_search(upload_path, candidates)
    engine = "clip"
    if scores is not None:
        ranked = [(item, score) for item, score in zip(candidates, scores)]
    else:
        engine = "visual"
        ranked = perceptual_search(upload_path, candidates)

    ranked = sorted(ranked, key=lambda result: result[1], reverse=True)
    print(json.dumps({
        "engine": engine,
        "ranked": [{"slug": item["slug"], "score": score} for item, score in ranked],
    }, ensure_ascii=False))


if __name__ == "__main__":
    main()
