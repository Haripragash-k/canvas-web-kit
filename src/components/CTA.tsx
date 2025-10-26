import { ArrowRight, Smartphone } from "lucide-react";
import { Button } from "@/components/ui/button";

const CTA = () => {
  return (
    <section className="py-16 md:py-24 bg-gradient-to-br from-primary via-accent to-secondary relative overflow-hidden">
      <div className="absolute inset-0 bg-[radial-gradient(circle_at_50%_50%,_rgba(255,255,255,0.1),_transparent_50%)]"></div>
      
      <div className="container mx-auto px-4 relative z-10">
        <div className="max-w-3xl mx-auto text-center text-primary-foreground space-y-6">
          <h2 className="text-3xl md:text-5xl font-bold">
            Ready to Get Started?
          </h2>
          <p className="text-lg md:text-xl opacity-90">
            Join thousands of satisfied customers who trust MEDICO for their medicine needs. 
            Experience healthcare delivery like never before.
          </p>
          
          <div className="flex flex-col sm:flex-row gap-4 justify-center pt-4">
            <Button 
              size="lg" 
              variant="secondary"
              className="gap-2 shadow-xl hover:shadow-2xl transition-shadow"
            >
              <Smartphone className="w-5 h-5" />
              Download App
            </Button>
            <Button 
              size="lg" 
              className="gap-2 bg-white text-primary hover:bg-white/90 shadow-xl hover:shadow-2xl transition-shadow"
            >
              Start Ordering <ArrowRight className="w-5 h-5" />
            </Button>
          </div>
          
          <div className="pt-8 flex flex-wrap justify-center gap-8 text-sm opacity-90">
            <div className="flex items-center gap-2">
              <div className="w-2 h-2 rounded-full bg-white"></div>
              <span>No Hidden Charges</span>
            </div>
            <div className="flex items-center gap-2">
              <div className="w-2 h-2 rounded-full bg-white"></div>
              <span>Free Delivery Over ₹500</span>
            </div>
            <div className="flex items-center gap-2">
              <div className="w-2 h-2 rounded-full bg-white"></div>
              <span>Verified Medicines</span>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
};

export default CTA;
